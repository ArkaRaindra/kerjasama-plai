<?php

namespace Tests\Feature;

use App\Filament\Resources\DokumenBiro\DokumenBiroResource;
use App\Filament\Resources\Faq\FaqResource;
use App\Filament\Resources\HalamanBiro\HalamanBiroResource;
use App\Filament\Resources\Jabatans\JabatanResource;
use App\Filament\Resources\Jabatans\Pages\CreateJabatan;
use App\Filament\Resources\Jabatans\Pages\EditJabatan;
use App\Filament\Resources\Kerjasamas\KerjasamaResource;
use App\Filament\Resources\Mitras\MitraResource;
use App\Filament\Resources\PengaturanSitus\PengaturanSitusResource;
use App\Filament\Resources\Publikasi\PublikasiResource;
use App\Filament\Resources\Stafs\Pages\CreateStaf;
use App\Filament\Resources\Stafs\Pages\EditStaf;
use App\Filament\Resources\Stafs\StafResource;
use App\Filament\Resources\UnitKerjas\Pages\CreateUnitKerja;
use App\Filament\Resources\UnitKerjas\Pages\EditUnitKerja;
use App\Filament\Resources\UnitKerjas\UnitKerjaResource;
use App\Filament\Widgets\OrganisasiBiro;
use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use App\Models\User;
use Database\Seeders\KerjasamaContohSeeder;
use Database\Seeders\KerjasamaOrganisasiDemoSeeder;
use Database\Seeders\KerjasamaPortalSeeder;
use Filament\Facades\Filament;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KerjasamaOrganizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->seed(KerjasamaOrganisasiDemoSeeder::class);
        $this->seed(KerjasamaPortalSeeder::class);
        $this->seed(KerjasamaContohSeeder::class);
        \App\Models\Publikasi::create(['portal_kerjasama' => true, 'jenis' => 'pengumuman', 'judul' => 'Publikasi Kerja Sama', 'slug' => 'pengujian-kerja-sama', 'isi' => 'Isi pengujian.', 'penulis' => 'Biro', 'tanggal' => today()]);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    public function test_add_and_edit_links_open_full_pages_for_all_content_resources(): void
    {
        foreach ([PublikasiResource::class, FaqResource::class, DokumenBiroResource::class, HalamanBiroResource::class, PengaturanSitusResource::class, UnitKerjaResource::class, JabatanResource::class, StafResource::class, MitraResource::class, KerjasamaResource::class] as $resource) {
            $pageClass = $resource::getPages()['index']->getPage();
            $model = $resource::getModel();
            $record = $resource::getEloquentQuery()->firstOrFail();
            $this->get($resource::getUrl('edit', ['record' => $record]))->assertOk();
            Livewire::test($pageClass)->assertTableActionHasUrl('edit', $resource::getUrl('edit', ['record' => $record]), $record);
            if ($resource::canCreate()) {
                $this->get($resource::getUrl('create'))->assertOk();
                Livewire::test($pageClass)->assertActionHasUrl('create', $resource::getUrl('create'));
            }
        }
        $this->get('/admin')->assertSee('Unit Kerja')->assertSee('Pejabat &amp; Staf', false)->assertSee('Jabatan');
        Livewire::test(OrganisasiBiro::class)->assertSuccessful()->assertSee('Pejabat &amp; staf', false);
    }

    public function test_staff_name_edits_do_not_rename_the_position_or_unit_and_publication_is_explicit(): void
    {
        Livewire::test(CreateUnitKerja::class)->fillForm(['kode' => 'UNIT-TEST', 'nama' => 'Unit Pengujian', 'aktif' => true, 'urutan' => 0])->call('create')->assertHasNoFormErrors();
        $unit = UnitKerja::query()->where('kode', 'UNIT-TEST')->sole();
        Livewire::test(CreateJabatan::class)->fillForm(['kode' => 'JAB-TEST', 'nama' => 'Petugas Pengujian', 'unit_kerja_id' => $unit->id, 'uraian' => 'Tugas khusus pengujian.', 'aktif' => true, 'tampil_struktur' => true, 'urutan' => 0])->call('create')->assertHasNoFormErrors();
        $position = Jabatan::query()->where('kode', 'JAB-TEST')->sole();
        Livewire::test(CreateStaf::class)->fillForm(['kode' => 'STAF-TEST', 'nama' => 'Nama Staf Awal', 'jabatan_id' => $position->id, 'aktif' => true, 'publikasikan_nama' => false, 'urutan' => 0])->call('create')->assertHasNoFormErrors();
        $staff = Staf::query()->where('kode', 'STAF-TEST')->sole();
        Livewire::test(EditStaf::class, ['record' => $staff->id])->fillForm(['nama' => 'Nama Staf Terbaru'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('Petugas Pengujian', $position->fresh()->nama);
        $this->assertSame('Unit Pengujian', $unit->fresh()->nama);
        $this->assertSame('STAF-TEST', $staff->fresh()->kode);
        $pejabat = json_encode(\App\Content\Kerjasama::page('profil.pejabat-staf', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Petugas Pengujian', $pejabat);
        $this->assertStringContainsString('Nama belum dipublikasikan', $pejabat);
        $this->assertStringNotContainsString('Nama Staf Terbaru', $pejabat);
        Livewire::test(EditStaf::class, ['record' => $staff->id])->fillForm(['publikasikan_nama' => true])->call('save')->assertHasNoFormErrors();
        $pejabat = json_encode(\App\Content\Kerjasama::page('profil.pejabat-staf', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Nama Staf Terbaru', $pejabat);
        $struktur = json_encode(\App\Content\Kerjasama::page('profil.struktur-organisasi', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Petugas Pengujian', $struktur);
        $this->assertStringContainsString('Nama Staf Terbaru', $struktur);
        $unit->update(['aktif' => false]);
        $pejabat = json_encode(\App\Content\Kerjasama::page('profil.pejabat-staf', false), JSON_UNESCAPED_UNICODE);
        $this->assertStringNotContainsString('Nama Staf Terbaru', $pejabat);
    }

    public function test_assignment_changes_only_update_the_staff_foreign_key(): void
    {
        $staff = Staf::query()->firstOrFail();
        $oldPosition = $staff->jabatan;
        $newPosition = Jabatan::query()->whereKeyNot($oldPosition->id)->firstOrFail();
        $oldTitle = $oldPosition->nama;
        $newTitle = $newPosition->nama;
        Livewire::test(EditStaf::class, ['record' => $staff->id])->fillForm(['jabatan_id' => $newPosition->id])->call('save')->assertHasNoFormErrors();
        $this->assertSame($newPosition->id, $staff->fresh()->jabatan_id);
        $this->assertSame($oldTitle, $oldPosition->fresh()->nama);
        $this->assertSame($newTitle, $newPosition->fresh()->nama);
        $count = Staf::query()->count();
        $newPosition->update(['nama' => 'Jabatan hasil pembaruan']);
        $this->seed(KerjasamaOrganisasiDemoSeeder::class);
        $this->assertSame('Jabatan hasil pembaruan', $newPosition->fresh()->nama);
        $this->assertSame($count, Staf::query()->count());
    }

    public function test_referenced_positions_and_units_cannot_be_deleted(): void
    {
        $position = Jabatan::query()->whereHas('stafs')->firstOrFail();
        $unit = $position->unitKerja;
        Livewire::test(EditJabatan::class, ['record' => $position->id])->assertActionHidden('delete');
        Livewire::test(EditUnitKerja::class, ['record' => $unit->id])->assertActionHidden('delete');
        $this->expectException(QueryException::class);
        $position->delete();
    }
}
