<?php

namespace App\Filament\Resources\PengaturanSitus\Pages;

use App\Filament\Resources\PengaturanSitus\PengaturanSitusResource;
use App\Filament\Support\EditPortalRecord;

class EditPengaturanSitus extends EditPortalRecord
{
    protected static string $resource = PengaturanSitusResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['email'] = $data['email'] ?? '';
        $data['hari_layanan'] = $data['hari_layanan'] ?? '';

        return $data;
    }
}
