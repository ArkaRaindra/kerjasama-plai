<?php

namespace App\Filament\Resources\Kerjasamas;

use App\Filament\Resources\Kerjasamas\RelationManagers\LuaranKerjasamaRelationManager;
use App\Filament\Resources\Kerjasamas\RelationManagers\TahapanKerjasamaRelationManager;
use App\Models\Kerjasama;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class KerjasamaResource extends Resource
{
    protected static ?string $slug = 'kerja-sama';

    protected static ?string $model = Kerjasama::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Project & Kerja Sama';

    protected static ?string $modelLabel = 'project & kerja sama';

    protected static ?string $pluralModelLabel = 'Project & Kerja Sama';

    protected static string|\UnitEnum|null $navigationGroup = 'Kerja Sama';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kerja Sama')->schema([
                Select::make('mitra_id')->label('Mitra')->relationship('mitra', 'nama')->searchable()->preload()->required(),
                TextInput::make('judul')->label('Judul project / kerja sama')->required()->maxLength(255),
                TextInput::make('slug')->label('Alamat singkat')->helperText('Huruf kecil, angka, dan tanda hubung. Contoh: pengujian-model-produksi.')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(200)->unique(ignoreRecord: true),
                Select::make('jenis')->label('Jenis dokumen')->options(Kerjasama::JENIS)->default('pks')->required()->native(false),
                TextInput::make('nomor')->label('Nomor dokumen')->maxLength(255),
                TextInput::make('bidang')->label('Bidang')->maxLength(255),
                Select::make('status')->label('Status')->options(Kerjasama::STATUS)->default(Kerjasama::STATUS_DALAM_PROSES)->required()->native(false),
                DatePicker::make('tanggal_mulai')->label('Tanggal mulai'),
                DatePicker::make('tanggal_selesai')->label('Tanggal selesai')->afterOrEqual('tanggal_mulai'),
                TextInput::make('lokasi')->label('Lokasi')->maxLength(255),
                Textarea::make('ringkasan')->label('Ringkasan')->rows(3)->columnSpanFull(),
                Textarea::make('deskripsi')->label('Deskripsi lengkap')->helperText('Pisahkan paragraf dengan satu baris kosong.')->rows(8)->columnSpanFull(),
                Toggle::make('sudah_menghasilkan_produk')->label('Sudah menghasilkan produk')->helperText('Aktifkan bila kolaborasi sudah menghasilkan produk atau luaran utama.')->default(false),
                Textarea::make('perkembangan')->label('Perkembangan hasil')->helperText('Ringkasan perkembangan penelitian atau hasil kolaborasi yang dapat dipublikasikan.')->rows(3)->columnSpanFull(),
            ])->columns(2)->columnSpanFull(),

            Section::make('Publikasi')->schema([
                TextInput::make('urutan')->label('Urutan tampil')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('terbit')->label('Terbitkan di situs')->default(false),
                Toggle::make('contoh')->label('Tandai sebagai data contoh')->helperText('Data contoh tidak pernah ditampilkan di situs publik.')->default(false),
            ])->columns(3)->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul')->searchable()->wrap(),
                TextColumn::make('mitra.nama')->label('Mitra')->searchable()->wrap(),
                TextColumn::make('jenis')->label('Jenis')->badge()->formatStateUsing(fn (Kerjasama $record): string => $record->jenisLabel()),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (Kerjasama $record): string => $record->statusLabel()),
                TextColumn::make('tanggal_mulai')->label('Mulai')->date('d M Y')->sortable(),
                TextColumn::make('tanggal_selesai')->label('Selesai')->date('d M Y')->toggleable(),
                ToggleColumn::make('sudah_menghasilkan_produk')->label('Produk'),
                ToggleColumn::make('terbit')->label('Terbit'),
                ToggleColumn::make('contoh')->label('Contoh'),
            ])
            ->defaultSort('tanggal_mulai', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options(Kerjasama::STATUS),
                SelectFilter::make('jenis')->label('Jenis')->options(Kerjasama::JENIS),
                TernaryFilter::make('terbit')->label('Terbit'),
                TernaryFilter::make('contoh')->label('Data contoh'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [
            TahapanKerjasamaRelationManager::class,
            LuaranKerjasamaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKerjasamas::route('/'),
            'create' => Pages\CreateKerjasama::route('/create'),
            'edit' => Pages\EditKerjasama::route('/{record}/edit'),
        ];
    }
}
