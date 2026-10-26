<?php

namespace App\Filament\Resources\HelpdeskLaporans\Pages;

use App\Filament\Resources\HelpdeskLaporans\HelpdeskLaporanResource;
use App\Models\HelpdeskLaporan;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListHelpdeskLaporans extends ListRecords
{
    protected static string $resource = HelpdeskLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'semua' => Tab::make('Semua'),
        ];

        foreach (HelpdeskLaporan::statusLabels() as $status => $label) {
            $tabs[$status] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', $status))
                ->badge(fn (): int => HelpdeskLaporan::query()->where('status', $status)->count());
        }

        return $tabs;
    }
}
