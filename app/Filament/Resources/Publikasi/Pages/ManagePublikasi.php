<?php

namespace App\Filament\Resources\Publikasi\Pages;

use App\Filament\Resources\Publikasi\PublikasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ManagePublikasi extends ListRecords
{
    protected static string $resource = PublikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
