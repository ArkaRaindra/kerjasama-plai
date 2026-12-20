<?php

namespace Tests\Feature;

use App\Content\Kerjasama;
use App\Content\Navigation;
use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnershipRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_partnership_menu_page_renders_with_the_existing_theme(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSeeText('Menghubungkan Keahlian Kampus dengan Tantangan Nyata')
            ->assertSee('assets/css/portal.css', false);

        foreach (Navigation::sections() as $section) {
            $this->get(route($section['key'].'.index'))->assertOk()->assertSee('Biro Bisnis dan Kerja Sama');
            foreach ($section['children'] as $page) {
                $this->get(Navigation::href($section['key'], $page))->assertOk()
                    ->assertSee($page['label'])->assertSee('assets/css/portal.css', false);
            }
        }
    }

    public function test_hidden_profile_pages_redirect_and_keep_directory_data_available_internally(): void
    {
        $this->get('/profil/pejabat-staf')->assertStatus(301)->assertRedirect(route('home'));
        $this->get('/profil/struktur-organisasi')->assertStatus(301)->assertRedirect(route('home'));
        $this->get('/profil/kontak')->assertStatus(301)->assertRedirect(route('alur.pengajuan'));

        $unit = UnitKerja::create(['kode' => 'LAYANAN', 'nama' => 'Unit Layanan']);
        $position = Jabatan::create(['kode' => 'PETUGAS', 'nama' => 'Petugas Layanan', 'unit_kerja_id' => $unit->id]);
        Staf::create(['kode' => 'PETUGAS-01', 'jabatan_id' => $position->id, 'nama' => 'Petugas CMS', 'aktif' => true]);

        $page = Kerjasama::page('profil.pejabat-staf', false);
        $json = json_encode($page, JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Petugas Layanan', $json);
        $this->assertStringContainsString('Nama belum dipublikasikan', $json);
        $this->assertStringNotContainsString('Petugas CMS', $json);
    }

    public function test_retired_public_and_admin_routes_are_not_registered(): void
    {
        foreach (['/sdm', '/sdm/rekrutmen', '/organisasi', '/umum', '/akademik', '/akademik/kalender', '/perpustakaan', '/informasi/rekrutmen', '/informasi/berita/contoh-tampilan-layanan-akademik', '/admin/formasi-rekrutmen', '/admin/panduan-akademik', '/admin/formulir-dokumen'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->post('/helpdesk', [])->assertNotFound();
    }

    public function test_retired_partnership_sections_redirect_permanently_to_their_replacements(): void
    {
        foreach (['/profil', '/profil/tentang-biro', '/profil/visi-misi', '/layanan', '/layanan/ai-readiness', '/dokumen', '/dokumen/panduan', '/dokumen/mou-pks'] as $path) {
            $this->get($path)->assertStatus(301)->assertRedirect(route('home'));
        }
        $this->get('/pilar')->assertStatus(301)->assertRedirect(route('alur.index'));
        $this->get('/pilar/riset-terapan')->assertStatus(301)->assertRedirect(route('alur.index'));
        $this->get('/profil/kontak')->assertStatus(301)->assertRedirect(route('alur.pengajuan'));
        $this->get('/proyek')->assertStatus(301)->assertRedirect(route('project.index'));
        $this->get('/proyek/studi-kasus')->assertStatus(301)->assertRedirect(route('project.index'));
        $this->get('/proyek/mitra')->assertStatus(301)->assertRedirect(route('mitra.index'));
    }

    public function test_primary_navigation_uses_the_three_remaining_sections(): void
    {
        $this->assertSame(
            ['Alur Kemitraan', 'Project', 'Mitra'],
            array_column(Navigation::primary(), 'label'),
        );
        $this->assertSame(['alur', 'project', 'mitra', 'informasi'], array_column(Navigation::sections(), 'key'));
        $this->assertSame(['profil', 'pilar', 'layanan', 'dokumen'], array_column(Kerjasama::hiddenSections(), 'key'));
    }

    public function test_existing_legacy_articles_cannot_be_read_through_partnership_urls(): void
    {
        $post = \App\Models\Publikasi::create([
            'portal_kerjasama' => false, 'jenis' => 'pengumuman',
            'judul' => 'Pengumuman situs terdahulu', 'slug' => 'pengumuman-lama',
            'isi' => 'Konten situs terdahulu.', 'penulis' => 'Pengelola lama',
            'tanggal' => today(), 'terbit' => true,
        ]);

        $this->get('/informasi/berita/'.$post->slug)->assertNotFound();
        $this->get('/informasi/pengumuman')->assertOk()->assertDontSee($post->judul);
        $this->assertDatabaseHas('publikasis', ['id' => $post->id]);
    }
}
