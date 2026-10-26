<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\HelpdeskLaporans\HelpdeskLaporanResource;
use App\Models\HelpdeskLaporan;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class PertanyaanTerbaru extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Pengajuan terbaru';

    public function table(Table $table): Table
    {
        return $table->query(HelpdeskLaporan::query()->latest())->columns([
            TextColumn::make('kode')->label('Kode'),
            TextColumn::make('nama')->label('Pengirim')->wrap(),
            TextColumn::make('kategori')->label('Bidang kolaborasi')->wrap(),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn ($state) => HelpdeskLaporan::statusLabels()[$state] ?? $state),
            TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y H:i')->timezone('Asia/Jakarta'),
        ])->recordActions([
            Action::make('tangani')->label('Tindak lanjuti')->url(fn (HelpdeskLaporan $record) => HelpdeskLaporanResource::getUrl('edit', ['record' => $record])),
        ])->paginated([5])->defaultPaginationPageOption(5)->emptyStateHeading('Belum ada pengajuan masuk')->emptyStateDescription('Pengajuan dari formulir situs akan muncul di sini.');
    }
}
