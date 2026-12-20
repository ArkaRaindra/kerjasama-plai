<?php

namespace Tests\Feature;

use App\Filament\Resources\Kerjasamas\KerjasamaResource;
use App\Filament\Resources\Kerjasamas\Pages\CreateKerjasama;
use App\Filament\Resources\Kerjasamas\Pages\EditKerjasama;
use App\Filament\Resources\Kerjasamas\RelationManagers\LuaranKerjasamaRelationManager;
use App\Filament\Resources\Kerjasamas\RelationManagers\TahapanKerjasamaRelationManager;
use App\Filament\Resources\Mitras\MitraResource;
use App\Filament\Resources\Mitras\Pages\CreateMitra;
use App\Filament\Resources\Mitras\Pages\EditMitra;
use App\Models\Kerjasama;
use App\Models\LuaranKerjasama;
use App\Models\Mitra;
use App\Models\TahapanKerjasama;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KerjasamaDataAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    public function test_admin_can_create_and_edit_partners_and_cooperation_records(): void
    {
        Livewire::test(CreateMitra::class)->fillForm([
            'nama' => 'PT Mitra Pengujian',
            'slug' => 'pt-mitra-pengujian',
            'kategori' => 'Industri',
            'wilayah' => 'Sleman',
            'deskripsi' => 'Mitra untuk pengujian admin.',
            'latitude' => '-7.7828',
            'longitude' => '110.3671',
            'urutan' => 1,
            'terbit' => true,
            'contoh' => false,
        ])->call('create')->assertHasNoFormErrors();

        $mitra = Mitra::where('slug', 'pt-mitra-pengujian')->sole();
        $this->assertSame('PT Mitra Pengujian', $mitra->nama);
        $this->assertTrue($mitra->hasCoordinates());
        $this->get(MitraResource::getUrl('edit', ['record' => $mitra]))->assertOk()->assertSee('PT Mitra Pengujian');

        Livewire::test(CreateKerjasama::class)->fillForm([
            'mitra_id' => $mitra->id,
            'judul' => 'Project Pengujian Admin',
            'slug' => 'project-pengujian-admin',
            'jenis' => 'pks',
            'nomor' => 'PKS/ADM/001',
            'bidang' => 'Riset Terapan',
            'status' => Kerjasama::STATUS_BERJALAN,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->addYear()->toDateString(),
            'ringkasan' => 'Ringkasan project admin.',
            'deskripsi' => 'Deskripsi project admin.',
            'perkembangan' => 'Perkembangan project admin.',
            'sudah_menghasilkan_produk' => true,
            'lokasi' => 'Sleman',
            'urutan' => 1,
            'terbit' => true,
            'contoh' => false,
        ])->call('create')->assertHasNoFormErrors();

        $kerjasama = Kerjasama::where('slug', 'project-pengujian-admin')->sole();
        $this->assertSame($mitra->id, $kerjasama->mitra_id);
        $this->assertTrue($kerjasama->sudah_menghasilkan_produk);
        $this->assertSame('Perkembangan project admin.', $kerjasama->perkembangan);
        $this->assertSame(KerjasamaResource::getRelations(), [TahapanKerjasamaRelationManager::class, LuaranKerjasamaRelationManager::class]);
        $this->get(KerjasamaResource::getUrl('edit', ['record' => $kerjasama]))->assertOk()->assertSee('Project Pengujian Admin');

        TahapanKerjasama::create(['kerjasama_id' => $kerjasama->id, 'judul' => 'Tahapan Admin', 'urutan' => 1]);
        LuaranKerjasama::create(['kerjasama_id' => $kerjasama->id, 'judul' => 'Luaran Admin', 'urutan' => 1]);
        $this->get(KerjasamaResource::getUrl('edit', ['record' => $kerjasama]))->assertOk()
            ->assertSee('Tahapan Kerja Sama')->assertSee('Luaran Kerja Sama');

        Livewire::test(EditMitra::class, ['record' => $mitra->id])->fillForm(['nama' => 'PT Mitra Pengujian Diperbarui'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('PT Mitra Pengujian Diperbarui', $mitra->fresh()->nama);
        Livewire::test(EditKerjasama::class, ['record' => $kerjasama->id])->fillForm(['status' => Kerjasama::STATUS_SELESAI])->call('save')->assertHasNoFormErrors();
        $this->assertSame(Kerjasama::STATUS_SELESAI, $kerjasama->fresh()->status);
    }

    public function test_admin_can_manage_cooperation_stages_and_outputs(): void
    {
        $mitra = Mitra::create([
            'nama' => 'Mitra Bentuk Relasi', 'slug' => 'mitra-bentuk-relasi', 'terbit' => true, 'contoh' => true,
        ]);
        $kerjasama = Kerjasama::create([
            'mitra_id' => $mitra->id, 'judul' => 'Project Relasi', 'slug' => 'project-relasi',
            'status' => Kerjasama::STATUS_DALAM_PROSES, 'terbit' => false, 'contoh' => true,
        ]);

        Livewire::test(TahapanKerjasamaRelationManager::class, [
            'ownerRecord' => $kerjasama,
            'pageClass' => EditKerjasama::class,
        ])->callTableAction('create', data: [
            'judul' => 'Tahapan dari Relation Manager', 'deskripsi' => 'Keterangan tahapan.', 'urutan' => 1,
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('tahapan_kerjasamas', ['kerjasama_id' => $kerjasama->id, 'judul' => 'Tahapan dari Relation Manager']);

        Livewire::test(LuaranKerjasamaRelationManager::class, [
            'ownerRecord' => $kerjasama,
            'pageClass' => EditKerjasama::class,
        ])->callTableAction('create', data: [
            'judul' => 'Luaran dari Relation Manager',
            'jenis' => 'Laporan',
            'url' => 'https://contoh.ac.id/luaran',
            'dokumentasi_url' => 'https://contoh.ac.id/dokumentasi',
            'urutan' => 1,
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('luaran_kerjasamas', [
            'kerjasama_id' => $kerjasama->id,
            'judul' => 'Luaran dari Relation Manager',
            'dokumentasi_url' => 'https://contoh.ac.id/dokumentasi',
        ]);
    }
}
