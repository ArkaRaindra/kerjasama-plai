<?php

namespace Tests\Feature;

use App\Content\Kerjasama;
use App\Content\KerjasamaCms;
use App\Filament\Resources\DokumenBiro\DokumenBiroResource;
use App\Filament\Resources\DokumenBiro\Pages\CreateDokumenBiro;
use App\Filament\Resources\HelpdeskLaporans\Pages\EditHelpdeskLaporan;
use App\Models\Dokumen;
use App\Models\HelpdeskLaporan;
use App\Models\PengaturanSitus;
use App\Models\Publikasi;
use App\Models\User;
use Database\Seeders\KerjasamaPortalSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class KerjasamaCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->seed(KerjasamaPortalSeeder::class);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_admin_documents_reach_the_correct_category_and_missing_files_have_no_link(): void
    {
        Storage::fake('public');
        Livewire::test(CreateDokumenBiro::class)->fillForm([
            'slug' => 'mou-pengujian', 'judul' => 'Format Kesepakatan Pengujian',
            'jenis' => Dokumen::FORMULIR, 'kategori' => 'Perjanjian', 'format' => 'PDF',
            'urutan' => 0, 'terbit' => true,
        ])->call('create')->assertHasNoFormErrors();
        $document = Dokumen::where('slug', 'mou-pengujian')->sole();
        $this->assertTrue((bool) $document->portal_kerjasama);
        $this->assertSame(Dokumen::FORMULIR, $document->jenis);
        $this->get('/dokumen/mou-pks')->assertStatus(301)->assertRedirect(route('home'));
        $this->get('/dokumen/formulir')->assertStatus(301)->assertRedirect(route('home'));

        $document->update(['berkas' => 'dokumen/kerjasama/mou-test.pdf']);
        $card = collect(Kerjasama::documents())->firstWhere('slug', 'mou-pengujian');
        $this->assertNotNull($card);
        $this->assertNull($card['url']);
        Storage::disk('public')->put($document->berkas, '%PDF-test');
        $card = collect(Kerjasama::documents())->firstWhere('slug', 'mou-pengujian');
        $this->assertStringContainsString('/storage/dokumen/kerjasama/mou-test.pdf', $card['url']);
        $document->update(['terbit' => false]);
        $this->assertNull(collect(Kerjasama::documents())->firstWhere('slug', 'mou-pengujian'));

        $legacy = Dokumen::create(['judul' => 'Dokumen portal lama', 'jenis' => Dokumen::PANDUAN, 'terbit' => true]);
        $this->get(DokumenBiroResource::getUrl('edit', ['record' => $legacy]))->assertNotFound();
    }

    public function test_agenda_publication_and_reseeding_preserve_operator_choices(): void
    {
        $post = Publikasi::create([
            'portal_kerjasama' => true, 'jenis' => 'agenda', 'judul' => 'Diskusi Mitra Pengujian',
            'slug' => 'diskusi-mitra-pengujian', 'isi' => 'Agenda kerja sama.', 'penulis' => 'Biro',
            'tanggal' => today()->addDay(), 'mulai' => now()->addWeek(), 'selesai' => now()->addWeek()->addHour(), 'terbit' => true,
        ]);
        $this->get('/informasi/agenda')->assertDontSee($post->judul);
        $post->update(['tanggal' => today()]);
        $this->get('/')->assertSee($post->judul);
        $this->get('/informasi/agenda')->assertSee($post->judul);
        $this->get('/informasi/berita/'.$post->slug)->assertOk()->assertSee('Agenda kerja sama.');
        $settings = PengaturanSitus::where('portal_kerjasama', true)->sole();
        $settings->update(['alamat' => 'Ruang kerja sama hasil edit']);
        Dokumen::where('portal_kerjasama', true)->update(['terbit' => false]);
        $this->seed(KerjasamaPortalSeeder::class);
        $this->assertSame('Ruang kerja sama hasil edit', Kerjasama::contact()['address']);
        $this->assertSame([], Kerjasama::documents());
        $this->assertSame(5, Dokumen::where('portal_kerjasama', true)->count());
    }

    public function test_example_publications_are_hidden_from_public_pages(): void
    {
        Publikasi::create([
            'portal_kerjasama' => true, 'jenis' => 'pengumuman', 'judul' => 'Pengumuman Contoh Publik',
            'slug' => 'pengumuman-contoh-publik', 'isi' => 'Isi contoh.', 'penulis' => 'Biro',
            'tanggal' => today(), 'contoh' => true, 'terbit' => true,
        ]);

        $this->get('/informasi/pengumuman')->assertOk()->assertDontSee('Pengumuman Contoh Publik');
        $this->get('/informasi/berita/pengumuman-contoh-publik')->assertNotFound();
        $this->assertSame([], KerjasamaCms::publications('pengumuman'));
    }

    public function test_partnership_category_and_existing_ticket_identity_survive_admin_updates(): void
    {
        $ticket = HelpdeskLaporan::create([
            'kode' => 'BAP-261023-ABCD', 'nama' => 'PIC Mitra', 'email' => 'pic@example.org',
            'organisasi' => 'Organisasi Pengujian', 'telepon' => '+628123456789',
            'kategori' => HelpdeskLaporan::KATEGORI_KEMITRAAN[0], 'pesan' => 'Permintaan diskusi.', 'status' => HelpdeskLaporan::BARU,
        ]);
        Livewire::test(EditHelpdeskLaporan::class, ['record' => $ticket->id])->fillForm([
            'status' => HelpdeskLaporan::DIPROSES, 'tanggapan' => 'Diskusi sedang dijadwalkan.',
        ])->call('save')->assertHasNoFormErrors();
        $ticket->refresh();
        $this->assertSame(HelpdeskLaporan::DIPROSES, $ticket->status);
        $this->assertSame(HelpdeskLaporan::KATEGORI_KEMITRAAN[0], $ticket->kategori);
        $this->assertSame('BAP-261023-ABCD', $ticket->kode);
        $this->assertSame('pic@example.org', $ticket->email);
    }
}
