<?php

namespace App\Filament\Resources\HalamanBiro\Pages;

use App\Filament\Resources\HalamanBiro\HalamanBiroResource;
use Filament\Resources\Pages\ListRecords;

class ManageHalamanBiro extends ListRecords
{
    protected static string $resource = HalamanBiroResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
