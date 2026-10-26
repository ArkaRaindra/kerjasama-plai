<?php

namespace App\Filament\Resources\HelpdeskLaporans\Pages;

use App\Filament\Resources\HelpdeskLaporans\HelpdeskLaporanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHelpdeskLaporan extends EditRecord
{
    protected static string $resource = HelpdeskLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['kode'], $data['email']);

        return $data;
    }
}
