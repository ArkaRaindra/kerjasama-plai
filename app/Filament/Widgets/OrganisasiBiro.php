<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Jabatans\JabatanResource;
use App\Filament\Resources\Stafs\StafResource;
use App\Filament\Resources\UnitKerjas\UnitKerjaResource;
use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrganisasiBiro extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Organisasi & Tim Biro';

    protected ?string $description = 'Unit, jabatan, dan data orang dikelola secara terpisah.';

    protected function getStats(): array
    {
        return [
            Stat::make('Unit kerja', UnitKerja::query()->count())->description('Kelola unit kerja')->url(UnitKerjaResource::getUrl()),
            Stat::make('Jabatan', Jabatan::query()->count())->description('Kelola daftar jabatan')->url(JabatanResource::getUrl()),
            Stat::make('Pejabat & staf', Staf::query()->count())->description('Kelola data staf')->url(StafResource::getUrl()),
        ];
    }
}
