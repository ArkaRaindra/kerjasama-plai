<?php

namespace App\Filament\Support;

use Illuminate\Database\Eloquent\Builder;

trait ScopesKerjasamaContent
{
    public static function isKerjasamaContent(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('portal_kerjasama', true);
    }
}
