<?php

namespace App\Filament\Resources\Kerjasamas\Pages;

use App\Filament\Resources\Kerjasamas\KerjasamaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKerjasama extends EditRecord
{
    protected static string $resource = KerjasamaResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
