<?php

namespace App\Filament\Resources\Kerjasamas\Pages;

use App\Filament\Resources\Kerjasamas\KerjasamaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKerjasama extends CreateRecord
{
    protected static string $resource = KerjasamaResource::class;

    protected static bool $canCreateAnother = false;
}
