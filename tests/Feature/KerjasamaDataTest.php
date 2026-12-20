<?php

namespace Tests\Feature;

use App\Models\Kerjasama;
use App\Models\LuaranKerjasama;
use App\Models\Mitra;
use App\Models\TahapanKerjasama;
use Database\Seeders\KerjasamaContohSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KerjasamaDataTest extends TestCase
{
    use RefreshDatabase;

    private function mitra(string $slug, array $overrides = []): Mitra
    {
        return Mitra::create(array_merge([
            'nama' => 'Mitra '.$slug,
            'slug' => $slug,
            'kategori' => 'Industri',
            'wilayah' => 'Sleman, D.I. Yogyakarta',
            'deskripsi' => 'Mitra pengujian kerja sama.',
            'logo' => 'assets/images/logo/BMD-LOGO.webp',
            'latitude' => -7.7828,
            'longitude' => 110.3671,
            'terbit' => true,
            'contoh' => false,
            'urutan' => 0,
        ], $overrides));
    }

    private function kerjasama(Mitra $mitra, string $slug, array $overrides = []): Kerjasama
    {
        return Kerjasama::create(array_merge([
            'mitra_id' => $mitra->id,
            'judul' => 'Project '.$slug,
            'slug' => $slug,
            'jenis' => 'pks',
            'nomor' => 'PKS/001/2026',
            'bidang' => 'Riset Terapan',
            'status' => Kerjasama::STATUS_BERJALAN,
            'tanggal_mulai' => today()->subMonth()->toDateString(),
            'tanggal_selesai' => today()->addYear()->toDateString(),
            'ringkasan' => 'Ringkasan project pengujian.',
            'deskripsi' => 'Paragraf pertama project pengujian.',
            'lokasi' => 'Sleman',
            'terbit' => true,
            'contoh' => false,
            'urutan' => 0,
        ], $overrides));
    }

    public function test_public_directory_only_lists_official_published_non_example_partners(): void
    {
        $resmi = $this->mitra('mitra-resmi');
        $tanpaKoordinat = $this->mitra('mitra-tanpa-koordinat', ['nama' => 'Mitra Tanpa Koordinat', 'logo' => null, 'latitude' => null, 'longitude' => null]);
        $contoh = $this->mitra('mitra-contoh', ['contoh' => true]);
        $proses = $this->mitra('mitra-proses', ['nama' => 'Mitra Masih Proses', 'latitude' => null, 'longitude' => null]);

        $ks = $this->kerjasama($resmi, 'project-resmi');
        TahapanKerjasama::create(['kerjasama_id' => $ks->id, 'judul' => 'Tahap Penjajakan', 'deskripsi' => 'Isi tahapan.', 'tanggal' => today(), 'urutan' => 1]);
        LuaranKerjasama::create(['kerjasama_id' => $ks->id, 'judul' => 'Luaran Laporan', 'jenis' => 'Laporan', 'deskripsi' => 'Isi luaran.', 'urutan' => 1]);
        $this->kerjasama($tanpaKoordinat, 'project-tanpa-koordinat', ['judul' => 'Project Tanpa Koordinat']);
        $this->kerjasama($contoh, 'project-contoh', ['contoh' => true]);
        $this->kerjasama($proses, 'project-proses', ['status' => Kerjasama::STATUS_DALAM_PROSES]);
        $this->kerjasama($resmi, 'project-draft', ['judul' => 'Project Draf', 'terbit' => false]);

        $index = $this->get('/mitra')->assertOk()
            ->assertSee($resmi->nama)
            ->assertSee($tanpaKoordinat->nama)
            ->assertDontSee('Mitra mitra-contoh')
            ->assertDontSee('Mitra Masih Proses')
            ->assertSee('2 mitra dengan kerja sama resmi ditampilkan.')
            ->assertSee('id="mitra-map"', false)
            ->assertSee('mitra-map-data', false)
            ->assertSee('"name":"Mitra mitra-resmi"', false)
            ->assertDontSee('"name":"Mitra Tanpa Koordinat"', false)
            ->assertSee(route('mitra.detail', $resmi->slug), false)
            ->assertDontSee('unpkg.com/leaflet', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/leaflet', false)
            ->assertSee('Peta dibundel bersama aset situs melalui npm/Vite', false);
        $this->assertStringContainsString('1 mitra belum mencantumkan koordinat', $index->getContent());

        $this->get('/mitra/'.$resmi->slug)->assertOk()
            ->assertSee($resmi->nama)->assertSee($ks->judul)
            ->assertSee('Tahap Penjajakan')->assertSee('Luaran Laporan');
        $this->get('/mitra/'.$tanpaKoordinat->slug)->assertOk()->assertSee($tanpaKoordinat->nama);
        $this->get('/mitra/'.$contoh->slug)->assertNotFound();
        $this->get('/mitra/'.$proses->slug)->assertNotFound();

        $project = $this->get('/project')->assertOk()
            ->assertSee($ks->judul)
            ->assertDontSee('Project project-contoh')
            ->assertDontSee('Project project-proses')
            ->assertDontSee('Project Draf');
        $this->get('/project/'.$ks->slug)->assertOk()
            ->assertSee($ks->judul)->assertSee('Tahap Penjajakan')->assertSee('Luaran Laporan');
        $this->get('/project/project-contoh')->assertNotFound();
        $this->get('/project/project-draft')->assertNotFound();

        $this->assertCount(1, \App\Content\Kerjasama::partnerLogos());
        $this->get('/')->assertSee($resmi->nama, false);
    }

    public function test_filters_search_and_project_statistics_use_published_data(): void
    {
        $industri = $this->mitra('mitra-industri', ['kategori' => 'Industri']);
        $pendidikan = $this->mitra('mitra-pendidikan', ['kategori' => 'Pendidikan']);
        $berjalan = $this->kerjasama($industri, 'project-berjalan');
        $selesai = $this->kerjasama($pendidikan, 'project-selesai', ['status' => Kerjasama::STATUS_SELESAI]);
        LuaranKerjasama::create(['kerjasama_id' => $berjalan->id, 'judul' => 'Luaran Berjalan', 'urutan' => 1]);
        LuaranKerjasama::create(['kerjasama_id' => $selesai->id, 'judul' => 'Luaran Selesai', 'urutan' => 1]);

        $this->get('/mitra?kategori=Pendidikan')->assertOk()
            ->assertSee($pendidikan->nama)->assertDontSee($industri->nama);
        $this->get('/mitra?cari=pendidikan')->assertOk()
            ->assertSee($pendidikan->nama)->assertDontSee($industri->nama);

        $this->get('/project?status=selesai')->assertOk()
            ->assertSee($selesai->judul)->assertDontSee($berjalan->judul);
        $this->get('/project?cari=berjalan')->assertOk()
            ->assertSee($berjalan->judul)->assertDontSee($selesai->judul);

        $mou = $this->kerjasama($industri, 'project-mou', [
            'judul' => 'Project MoU Riset', 'jenis' => 'mou', 'bidang' => 'Kecerdasan Buatan',
        ]);
        $this->get('/project?jenis=mou')->assertOk()
            ->assertSee($mou->judul)->assertDontSee($berjalan->judul)->assertDontSee($selesai->judul);
        $this->get('/project?bidang=Kecerdasan+Buatan')->assertOk()
            ->assertSee($mou->judul)->assertDontSee($berjalan->judul);
        $this->get('/project?cari=mitra-pendidikan')->assertOk()
            ->assertSee($selesai->judul)->assertDontSee($berjalan->judul);
        $this->get('/project?jenis=moa&status=berjalan')->assertOk()
            ->assertDontSee($mou->judul)->assertDontSee($selesai->judul);
        $this->get('/project')->assertOk()
            ->assertSee('2')
            ->assertSee('Mitra kerja sama')
            ->assertSee('Kerja sama berjalan')
            ->assertSee('Kerja sama selesai')
            ->assertSee('Luaran terpublikasi');
    }

    public function test_partner_and_project_pages_show_period_duration_product_progress_and_documentation(): void
    {
        $mitra = $this->mitra('mitra-lengkap');
        $kerjasama = $this->kerjasama($mitra, 'project-lengkap', [
            'tanggal_mulai' => '2026-01-15',
            'tanggal_selesai' => '2027-03-15',
            'perkembangan' => 'Prototipe sudah diuji pada lokasi mitra.',
            'sudah_menghasilkan_produk' => true,
        ]);
        LuaranKerjasama::create([
            'kerjasama_id' => $kerjasama->id,
            'judul' => 'Purwarupa Sistem',
            'jenis' => 'Produk',
            'deskripsi' => 'Purwarupa hasil kolaborasi.',
            'url' => 'https://contoh.ac.id/purwarupa',
            'dokumentasi_url' => 'https://contoh.ac.id/dokumentasi',
            'urutan' => 1,
        ]);

        $this->get('/mitra/'.$mitra->slug)->assertOk()
            ->assertSee('Masa kerja sama')
            ->assertSee('15 Januari 2026')
            ->assertSee('15 Maret 2027')
            ->assertSee('Durasi kerja sama')
            ->assertSee('1 tahun 2 bulan')
            ->assertSee('Sudah menghasilkan produk')
            ->assertSee('Prototipe sudah diuji pada lokasi mitra.')
            ->assertSee('Purwarupa Sistem')
            ->assertSee('https://contoh.ac.id/dokumentasi', false)
            ->assertSee('Dokumentasi');

        $this->get('/project/'.$kerjasama->slug)->assertOk()
            ->assertSee('Masa berlaku')
            ->assertSee('15 Januari 2026')
            ->assertSee('15 Maret 2027')
            ->assertSee('Durasi kerja sama')
            ->assertSee('1 tahun 2 bulan')
            ->assertSee('PKS Nomor PKS/001/2026')
            ->assertSee('Perkembangan Hasil')
            ->assertSee('Sudah menghasilkan produk')
            ->assertSee('Prototipe sudah diuji pada lokasi mitra.')
            ->assertSee('https://contoh.ac.id/dokumentasi', false)
            ->assertSee('Lihat dokumentasi', false);
    }

    public function test_example_seeder_is_flagged_and_never_appears_publicly(): void
    {
        $this->seed(KerjasamaContohSeeder::class);
        $this->seed(KerjasamaContohSeeder::class);

        $this->assertSame(2, Mitra::count());
        $this->assertSame(2, Kerjasama::count());
        $this->assertSame(0, Mitra::where('contoh', false)->count());
        $this->assertSame(0, Kerjasama::where('contoh', false)->count());

        $this->get('/mitra')->assertOk()
            ->assertDontSee('Contoh Mitra Industri Nusantara')
            ->assertDontSee('Contoh Mitra Lembaga Pendidikan')
            ->assertSee('Belum ada mitra yang cocok');
        $this->get('/project')->assertOk()
            ->assertDontSee('Contoh Kolaborasi')
            ->assertSee('Belum ada project yang cocok');
        $this->get('/')->assertOk()->assertDontSee('Contoh Mitra Industri Nusantara');
    }

    public function test_home_hero_and_navigation_keep_dark_theme_and_shared_baseline(): void
    {
        $css = (string) file_get_contents(public_path('assets/css/kerjasama.css'));
        $this->assertStringContainsString('.dark .ks-partnership-hero', $css);
        $this->assertStringContainsString('.dark .ks-partnership-hero .hero-stats>div', $css);
        $this->assertStringContainsString('.dark .ks-benefits>div', $css);

        $header = (string) file_get_contents(resource_path('views/Guest/Main/parts/header.blade.php'));
        $this->assertStringContainsString('group relative flex items-center', $header);
    }

    public function test_map_stays_below_sticky_header_and_sections_follow_light_and_dark_theme(): void
    {
        $layoutCss = (string) file_get_contents(public_path('assets/css/kerjasama.css'));
        $this->assertMatchesRegularExpression('/\.ks-mitra-map\s*\{[^}]*position:\s*relative[^}]*z-index:\s*0[^}]*isolation:\s*isolate/s', $layoutCss);

        $portalCss = (string) file_get_contents(public_path('assets/css/portal.css'));
        $this->assertStringContainsString('background: var(--biro-muted);', $portalCss);
        $this->assertStringContainsString('.dark .home-quote', $portalCss);

        $footer = (string) file_get_contents(resource_path('views/Portal/parts/footer.blade.php'));
        $this->assertStringContainsString('bg-white pt-16 dark:bg-[#003049]', $footer);
        $this->assertStringContainsString('dark:bg-[#00283C]', $footer);
        $this->assertStringContainsString('dark:text-white/75', $footer);
    }

    public function test_leaflet_is_bundled_through_npm_and_vite_not_loaded_from_a_cdn(): void
    {
        $package = json_decode((string) file_get_contents(base_path('package.json')), true);
        $this->assertArrayHasKey('leaflet', $package['dependencies'] ?? []);
        $this->assertStringContainsString("import L from 'leaflet'", (string) file_get_contents(base_path('resources/js/app.js')));
        $this->assertStringContainsString('leaflet/dist/leaflet.css', (string) file_get_contents(base_path('resources/css/app.css')));

        $this->get('/mitra')->assertOk()
            ->assertDontSee('<script src="https://unpkg.com', false)
            ->assertDontSee('<link rel="stylesheet" href="https://unpkg.com', false);
    }
}
