<?php

namespace App\Filament\Resources\PengaturanSitus\Pages;

use App\Filament\Resources\PengaturanSitus\PengaturanSitusResource;
use Filament\Resources\Pages\ListRecords;

class ManagePengaturanSitus extends ListRecords
{
    protected static string $resource = PengaturanSitusResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
