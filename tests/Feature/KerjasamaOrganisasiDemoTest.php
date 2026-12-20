<?php

namespace Tests\Feature;

use App\Content\Kerjasama;
use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use Database\Seeders\KerjasamaOrganisasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KerjasamaOrganisasiDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_is_visible_and_reseeding_preserves_admin_edits(): void
    {
        $this->seed(KerjasamaOrganisasiDemoSeeder::class);
        $this->assertSame(5, UnitKerja::count());
        $this->assertSame(8, Jabatan::count());
        $this->assertSame(8, Staf::count());
        $this->assertSame(5, Jabatan::where('tampil_struktur', true)->count());

        $this->get('/profil/pejabat-staf')->assertStatus(301)->assertRedirect(route('home'));
        $pejabat = json_encode(Kerjasama::page('profil.pejabat-staf', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Aditya Pratama', $pejabat);
        $this->assertStringContainsString('Intan Permatasari', $pejabat);
        $struktur = json_encode(Kerjasama::page('profil.struktur-organisasi', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Aditya Pratama', $struktur);
        $this->assertStringNotContainsString('Intan Permatasari', $struktur);

        $staff = Staf::where('kode', 'DEMO-KS-PERSONEL-KEPALA')->sole();
        $staff->update(['nama' => 'Nama Diperbarui Admin', 'publikasikan_nama' => false]);
        $staff->jabatan->update(['nama' => 'Jabatan Diperbarui Admin']);
        $this->seed(KerjasamaOrganisasiDemoSeeder::class);
        $this->assertSame(8, Staf::count());
        $this->assertSame(8, Jabatan::count());
        $this->assertSame('Nama Diperbarui Admin', $staff->fresh()->nama);
        $pejabat = json_encode(Kerjasama::page('profil.pejabat-staf', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Jabatan Diperbarui Admin', $pejabat);
        $this->assertStringNotContainsString('Nama Diperbarui Admin', $pejabat);
    }
}
