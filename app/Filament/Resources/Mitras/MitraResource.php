<?php

namespace App\Filament\Resources\Mitras;

use App\Models\Mitra;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class MitraResource extends Resource
{
    protected static ?string $slug = 'mitra';

    protected static ?string $model = Mitra::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Mitra Kerja Sama';

    protected static ?string $modelLabel = 'mitra kerja sama';

    protected static ?string $pluralModelLabel = 'Mitra Kerja Sama';

    protected static string|\UnitEnum|null $navigationGroup = 'Kerja Sama';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Mitra')->schema([
                TextInput::make('nama')->label('Nama mitra')->required()->maxLength(255),
                TextInput::make('slug')->label('Alamat singkat')->helperText('Huruf kecil, angka, dan tanda hubung. Contoh: pt-contoh-industri.')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(200)->unique(ignoreRecord: true),
                Select::make('kategori')->label('Kategori')->options(Mitra::KATEGORI),
                TextInput::make('wilayah')->label('Wilayah')->placeholder('Contoh: Sleman, D.I. Yogyakarta')->maxLength(255),
                Textarea::make('alamat')->label('Alamat')->rows(3)->columnSpanFull(),
                Textarea::make('deskripsi')->label('Deskripsi singkat')->rows(4)->columnSpanFull(),
                FileUpload::make('logo')->label('Logo mitra')->image()->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])->disk('public')->directory('mitra')->visibility('public')->maxSize(2048),
                TextInput::make('website')->label('Situs web')->url()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->maxLength(255),
                TextInput::make('telepon')->label('Telepon')->tel()->maxLength(50),
            ])->columns(2)->columnSpanFull(),

            Section::make('Lokasi Peta & Publikasi')->schema([
                TextInput::make('latitude')->label('Latitude')->rules(['nullable', 'numeric', 'between:-90,90'])->helperText('Kosongkan bila koordinat belum tersedia.'),
                TextInput::make('longitude')->label('Longitude')->rules(['nullable', 'numeric', 'between:-180,180'])->helperText('Kosongkan bila koordinat belum tersedia.'),
                TextInput::make('urutan')->label('Urutan tampil')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('terbit')->label('Terbitkan di situs')->default(false),
                Toggle::make('contoh')->label('Tandai sebagai data contoh')->helperText('Data contoh tidak pernah ditampilkan di situs publik.')->default(false),
            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')->label('Logo')->disk('public')->square()->height(36),
                TextColumn::make('nama')->label('Nama mitra')->searchable()->wrap(),
                TextColumn::make('kategori')->label('Kategori')->badge(),
                TextColumn::make('wilayah')->label('Wilayah')->toggleable(),
                TextColumn::make('kerjasamas_count')->label('Kerja sama')->counts('kerjasamas'),
                ToggleColumn::make('terbit')->label('Terbit'),
                ToggleColumn::make('contoh')->label('Contoh'),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
            ])
            ->defaultSort('urutan')
            ->filters([
                SelectFilter::make('kategori')->label('Kategori')->options(Mitra::KATEGORI),
                TernaryFilter::make('terbit')->label('Terbit'),
                TernaryFilter::make('contoh')->label('Data contoh'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMitras::route('/'),
            'create' => Pages\CreateMitra::route('/create'),
            'edit' => Pages\EditMitra::route('/{record}/edit'),
        ];
    }
}
