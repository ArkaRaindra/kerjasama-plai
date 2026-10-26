<?php

namespace App\Filament\Resources\DokumenBiro\Pages;

use App\Filament\Resources\DokumenBiro\DokumenBiroResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ManageDokumenBiro extends ListRecords
{
    protected static string $resource = DokumenBiroResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
