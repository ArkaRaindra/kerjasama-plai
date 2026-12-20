<?php

namespace Tests\Feature;

use App\Content\Articles;
use App\Content\Kerjasama;
use App\Filament\Resources\DokumenBiro\DokumenBiroResource;
use App\Filament\Resources\Faq\FaqResource;
use App\Filament\Resources\Faq\Pages\CreateFaq;
use App\Filament\Resources\HalamanBiro\HalamanBiroResource;
use App\Filament\Resources\HalamanBiro\Pages\EditHalamanBiro;
use App\Filament\Resources\HelpdeskLaporans\HelpdeskLaporanResource;
use App\Filament\Resources\Jabatans\JabatanResource;
use App\Filament\Resources\Kerjasamas\KerjasamaResource;
use App\Filament\Resources\Mitras\MitraResource;
use App\Filament\Resources\PengaturanSitus\Pages\EditPengaturanSitus;
use App\Filament\Resources\PengaturanSitus\PengaturanSitusResource;
use App\Filament\Resources\Publikasi\Pages\CreatePublikasi;
use App\Filament\Resources\Publikasi\Pages\EditPublikasi;
use App\Filament\Resources\Publikasi\PublikasiResource;
use App\Filament\Widgets\PertanyaanTerbaru;
use App\Filament\Widgets\RingkasanBiro;
use App\Models\Faq;
use App\Models\HalamanBiro;
use App\Models\PengaturanSitus;
use App\Models\Publikasi;
use App\Models\User;
use Database\Seeders\KerjasamaPortalSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class KerjasamaAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->seed(KerjasamaPortalSeeder::class);
    }

    private function loginAdmin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();
        $this->actingAs($user);

        return $user;
    }

    public function test_only_administrators_can_open_the_dashboard_and_resources(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Bisnis & Kerja Sama');
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->get(PublikasiResource::getUrl())->assertForbidden();
        $this->loginAdmin();
        $this->get('/admin')->assertOk()->assertSee('Ringkasan Biro');
        foreach ([PublikasiResource::class, DokumenBiroResource::class, FaqResource::class, HalamanBiroResource::class, PengaturanSitusResource::class, HelpdeskLaporanResource::class, JabatanResource::class, MitraResource::class, KerjasamaResource::class] as $resource) {
            $this->get($resource::getUrl())->assertOk();
        }
        Livewire::test(RingkasanBiro::class)->assertSuccessful()->assertSee('Pengajuan baru');
        Livewire::test(PertanyaanTerbaru::class)->assertSuccessful()->assertSee('Belum ada pengajuan masuk');
    }

    public function test_editor_can_create_and_publish_an_announcement_without_exposing_drafts(): void
    {
        $this->loginAdmin();
        Livewire::test(CreatePublikasi::class)->fillForm([
            'jenis' => 'pengumuman', 'judul' => 'Pengumuman dari admin', 'slug' => 'pengumuman-dari-admin',
            'kategori' => 'Layanan Biro', 'ringkasan' => 'Ringkasan dari dashboard', 'isi' => "Paragraf pertama.\n\nParagraf kedua.",
            'penulis' => 'Sekretariat', 'tanggal' => today()->toDateString(), 'contoh' => false, 'terbit' => false,
        ])->call('create')->assertHasNoFormErrors();
        $post = Publikasi::query()->where('slug', 'pengumuman-dari-admin')->sole();
        $url = route('informasi.berita.show', $post->slug);
        $this->get($url)->assertNotFound();
        $this->get('/informasi/pengumuman')->assertDontSee('Pengumuman dari admin');
        Livewire::test(EditPublikasi::class, ['record' => $post->id])->fillForm(['terbit' => true])->call('save')->assertHasNoFormErrors();
        $this->get('/informasi/pengumuman')->assertSee('Pengumuman dari admin');
        $this->get($url)->assertOk()->assertSee('Paragraf kedua.')->assertDontSee('Pengumuman contoh');
        $post->update(['tanggal' => today()->addDay()]);
        $this->get($url)->assertNotFound();
    }

    public function test_partnership_faq_edits_reach_public_pages_and_respect_publication(): void
    {
        $this->loginAdmin();
        Livewire::test(CreateFaq::class)->fillForm([
            'pertanyaan' => 'Bagaimana menghubungi admin biro?', 'jawaban' => 'Kirim melalui sekretariat.',
            'kategori' => 'Kontak', 'urutan' => 0, 'beranda' => true, 'terbit' => true,
        ])->call('create')->assertHasNoFormErrors();
        $this->get('/')->assertSee('Bagaimana menghubungi admin biro?')->assertSee('Pertanyaan Umum Kemitraan');
        $this->get('/informasi/faq')->assertSee('Kirim melalui sekretariat.')->assertSee('Hak Kekayaan Intelektual');
        $this->assertDatabaseHas('faqs', ['pertanyaan' => 'Bagaimana menghubungi admin biro?', 'terbit' => true]);
        Faq::query()->update(['terbit' => false]);
        $this->assertSame([], Kerjasama::faq());
        Publikasi::query()->update(['terbit' => false]);
        $this->assertSame([], Articles::all());
    }

    public function test_partnership_profile_and_contact_edits_reach_the_public_site(): void
    {
        $this->loginAdmin();
        $profile = HalamanBiro::query()->where('kunci', 'kerjasama.profil.tentang-biro')->sole();
        Livewire::test(EditHalamanBiro::class, ['record' => $profile->id])->fillForm([
            'judul' => 'Profil biro hasil edit', 'deskripsi' => 'Deskripsi terbaru biro', 'pengantar' => 'Pengantar terbaru dari admin.',
        ])->call('save')->assertHasNoFormErrors();
        $this->assertDatabaseHas('halaman_biros', ['id' => $profile->id, 'judul' => 'Profil biro hasil edit']);
        $this->get('/profil/tentang-biro')->assertStatus(301)->assertRedirect(route('home'));
        Livewire::test(EditPengaturanSitus::class, ['record' => PengaturanSitus::query()->where('portal_kerjasama', true)->sole()->id])->fillForm([
            'email' => 'sekretariat@example.org', 'email_contoh' => false, 'hari_layanan' => 'Senin–Jumat', 'jam_buka' => '08:30', 'jam_tutup' => '16:30',
        ])->call('save')->assertHasNoFormErrors();
        $this->assertDatabaseHas('pengaturan_situses', ['email' => 'sekretariat@example.org']);
        $this->get('/')->assertSee('mailto:sekretariat@example.org', false)->assertSee('border-t-4 border-[#ECA328] bg-white pt-16 dark:bg-[#003049]', false);
        $this->get('/alur/pengajuan')->assertSee('Inisiasi Diskusi Kolaborasi')->assertSee('sekretariat@example.org');
        $this->get('/alur')->assertSee('Email Biro Kerja Sama')->assertSee('sekretariat@example.org');
    }

    public function test_seed_is_repeatable_and_does_not_replace_operator_edits(): void
    {
        $settings = PengaturanSitus::query()->where('portal_kerjasama', true)->sole();
        $settings->update(['email' => 'edited@example.org']);
        $count = Publikasi::query()->count();
        $this->seed(KerjasamaPortalSeeder::class);
        $this->assertSame($count, Publikasi::query()->count());
        $this->assertSame('edited@example.org', $settings->fresh()->email);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_invalid_agenda_and_service_hours_are_rejected_by_the_admin_forms(): void
    {
        $this->loginAdmin();
        Livewire::test(CreatePublikasi::class)->fillForm([
            'jenis' => 'agenda', 'judul' => 'Agenda invalid', 'slug' => 'agenda-invalid', 'isi' => 'Keterangan kegiatan.',
            'penulis' => 'Biro Kerja Sama', 'tanggal' => today()->toDateString(), 'mulai' => '2026-11-05 10:00',
            'selesai' => '2026-11-05 09:00', 'contoh' => false, 'terbit' => true,
        ])->call('create')->assertHasFormErrors(['selesai' => 'after_or_equal']);
        $this->assertDatabaseMissing('publikasis', ['slug' => 'agenda-invalid']);
        Livewire::test(EditPengaturanSitus::class, ['record' => PengaturanSitus::query()->where('portal_kerjasama', true)->sole()->id])->fillForm([
            'jam_buka' => '16:30', 'jam_tutup' => '08:30',
        ])->call('save')->assertHasFormErrors(['jam_tutup' => 'after']);
    }

    public function test_admin_account_command_creates_an_authorized_account_without_a_default_password(): void
    {
        $this->artisan('kerjasama:admin', ['email' => 'pengelola@example.org', '--name' => 'Pengelola Biro'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'password-test-very-long')
            ->expectsQuestion('Ulangi password', 'password-test-very-long')
            ->assertExitCode(0);
        $user = User::query()->where('email', 'pengelola@example.org')->sole();
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertTrue(Hash::check('password-test-very-long', $user->password));
    }
}
