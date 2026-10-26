<?php

namespace App\Filament\Resources\Jabatans\Pages;

use App\Filament\Resources\Jabatans\JabatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListJabatans extends ListRecords
{
    protected static string $resource = JabatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),
            'struktur' => Tab::make('Struktur organisasi')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('tampil_struktur', true)),
            'aktif' => Tab::make('Jabatan aktif')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('aktif', true)),
        ];
    }
}
