<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected static ?string $title = 'Ringkasan Biro';

    public function getSubheading(): ?string
    {
        return 'Pantau pengajuan kemitraan dan kelola konten Biro Bisnis dan Kerja Sama.';
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('situs')->label('Lihat situs')->icon('heroicon-o-arrow-top-right-on-square')->url(route('home'))->openUrlInNewTab()];
    }
}
