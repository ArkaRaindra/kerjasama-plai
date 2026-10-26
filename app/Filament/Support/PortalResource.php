<?php

namespace App\Filament\Support;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Tables\Table;

abstract class PortalResource extends Resource
{
    public static function table(Table $table): Table
    {
        return $table->columns(static::columns())
            ->filters(static::filters())
            ->defaultSort('id', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    protected static function filters(): array
    {
        return [];
    }

    abstract protected static function columns(): array;
}
