<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\CreateRecord;

abstract class CreatePortalRecord extends CreateRecord
{
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (method_exists(static::$resource, 'isKerjasamaContent')) {
            $data['portal_kerjasama'] = true;
        }

        return $data;
    }
}
