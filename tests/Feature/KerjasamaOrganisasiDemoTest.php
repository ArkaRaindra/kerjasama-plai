<?php

namespace Tests\Feature;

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
        $this->get('/profil/pejabat-staf')->assertOk()->assertSee('Aditya Pratama')->assertSee('Intan Permatasari');
        $this->get('/profil/struktur-organisasi')->assertOk()->assertSee('Aditya Pratama')->assertDontSee('Intan Permatasari');

        $staff = Staf::where('kode', 'DEMO-KS-PERSONEL-KEPALA')->sole();
        $staff->update(['nama' => 'Nama Diperbarui Admin', 'publikasikan_nama' => false]);
        $staff->jabatan->update(['nama' => 'Jabatan Diperbarui Admin']);
        $this->seed(KerjasamaOrganisasiDemoSeeder::class);
        $this->assertSame(8, Staf::count());
        $this->assertSame(8, Jabatan::count());
        $this->assertSame('Nama Diperbarui Admin', $staff->fresh()->nama);
        $this->get('/profil/pejabat-staf')->assertSee('Jabatan Diperbarui Admin')->assertDontSee('Nama Diperbarui Admin');
    }
}
