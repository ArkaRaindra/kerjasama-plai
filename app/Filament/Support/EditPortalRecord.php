<?php

namespace App\Filament\Support;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

abstract class EditPortalRecord extends EditRecord
{
    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
