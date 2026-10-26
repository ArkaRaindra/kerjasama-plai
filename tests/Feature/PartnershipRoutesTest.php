<?php

namespace Tests\Feature;

use App\Content\Navigation;
use App\Models\HelpdeskLaporan;
use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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

    public function test_directory_keeps_roles_visible_and_personal_names_unpublished(): void
    {
        $this->get('/profil/pejabat-staf')->assertOk()->assertSee('Direktori belum dipublikasikan')->assertDontSee('Kepala Bagian Organisasi');
        $this->get('/profil/struktur-organisasi')->assertOk()->assertSee('Susunan Jabatan')->assertSee('Direktori belum dipublikasikan');

        $unit = UnitKerja::create(['kode' => 'LAYANAN', 'nama' => 'Unit Layanan']);
        $position = Jabatan::create(['kode' => 'PETUGAS', 'nama' => 'Petugas Layanan', 'unit_kerja_id' => $unit->id]);
        Staf::create(['kode' => 'PETUGAS-01', 'jabatan_id' => $position->id, 'nama' => 'Petugas CMS', 'aktif' => true]);
        $this->get('/profil/pejabat-staf')->assertOk()->assertSee('Petugas Layanan')->assertSee('Nama belum dipublikasikan')->assertDontSee('Petugas CMS');
    }

    public function test_retired_public_and_admin_routes_are_not_registered(): void
    {
        foreach (['/sdm', '/sdm/rekrutmen', '/organisasi', '/umum', '/akademik', '/akademik/kalender', '/perpustakaan', '/informasi/rekrutmen', '/dokumen/kebijakan', '/informasi/berita/contoh-tampilan-layanan-akademik', '/admin/formasi-rekrutmen', '/admin/panduan-akademik', '/admin/formulir-dokumen'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->post('/helpdesk', [])->assertNotFound();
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
