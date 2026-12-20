<?php

namespace App\Filament\Resources\HelpdeskLaporans;

use App\Filament\Resources\HelpdeskLaporans\Pages\CreateHelpdeskLaporan;
use App\Filament\Resources\HelpdeskLaporans\Pages\EditHelpdeskLaporan;
use App\Filament\Resources\HelpdeskLaporans\Pages\ListHelpdeskLaporans;
use App\Models\HelpdeskLaporan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HelpdeskLaporanResource extends Resource
{
    protected static ?string $model = HelpdeskLaporan::class;

    protected static ?string $slug = 'helpdesk-laporan';

    protected static ?string $navigationLabel = 'Pengajuan Kemitraan';

    protected static ?string $modelLabel = 'pengajuan kemitraan';

    protected static ?string $pluralModelLabel = 'pengajuan kemitraan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;

    protected static string|\UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'kode';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('kode')
                ->label('Kode pengajuan')
                ->disabled()
                ->dehydrated(false)
                ->hiddenOn('create'),
            TextInput::make('nama')
                ->label('Nama')
                ->required()
                ->maxLength(255),
            TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255)
                ->disabledOn('edit'),
            Select::make('kategori')
                ->label('Kategori')
                ->options(function (?HelpdeskLaporan $record): array {
                    $categories = HelpdeskLaporan::KATEGORI_KEMITRAAN;
                    // Existing tickets keep their original category when edited.
                    if ($record && ! in_array($record->kategori, $categories, true)) {
                        $categories[] = $record->kategori;
                    }

                    return array_combine($categories, $categories);
                })
                ->required()
                ->live()
                ->native(false),
            TextInput::make('kategori_lainnya')
                ->label('Bidang kolaborasi lainnya')
                ->visible(fn (Get $get): bool => $get('kategori') === HelpdeskLaporan::KATEGORI_LAINNYA)
                ->required(fn (Get $get): bool => $get('kategori') === HelpdeskLaporan::KATEGORI_LAINNYA)
                ->maxLength(255),
            TextInput::make('nim')
                ->label('Identitas pengajuan lama')
                ->visible(fn (?HelpdeskLaporan $record) => filled($record?->nim))
                ->maxLength(255),
            TextInput::make('organisasi')->label('Organisasi / perusahaan')->maxLength(255),
            TextInput::make('telepon')->label('Nomor narahubung')->tel()->maxLength(30),
            TextInput::make('persetujuan_pada')->label('Persetujuan penggunaan data pada')->disabled()->dehydrated(false),
            Select::make('status')
                ->label('Status')
                ->options(HelpdeskLaporan::statusLabels())
                ->default(HelpdeskLaporan::BARU)
                ->required()
                ->native(false),
            Textarea::make('pesan')
                ->label('Pesan')
                ->required()
                ->rows(5)
                ->columnSpanFull(),
            Textarea::make('tanggapan')
                ->label('Tanggapan untuk pemohon')
                ->rows(4)
                ->columnSpanFull(),
            Textarea::make('catatan_internal')
                ->label('Catatan internal')
                ->helperText('Tidak ditampilkan ke pemohon.')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('organisasi')->label('Organisasi')->searchable()->wrap(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->formatStateUsing(fn (HelpdeskLaporan $record): string => $record->kategoriLabel())
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => HelpdeskLaporan::statusLabels()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        HelpdeskLaporan::BARU => 'info',
                        HelpdeskLaporan::DIPROSES => 'warning',
                        HelpdeskLaporan::SELESAI => 'success',
                        HelpdeskLaporan::DITUTUP => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Dikirim')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHelpdeskLaporans::route('/'),
            'create' => CreateHelpdeskLaporan::route('/create'),
            'edit' => EditHelpdeskLaporan::route('/{record}/edit'),
        ];
    }
}
