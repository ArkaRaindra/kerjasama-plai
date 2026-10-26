<?php

namespace App\Filament\Resources\Stafs;

use App\Filament\Support\PortalResource;
use App\Models\Jabatan;
use App\Models\Staf;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class StafResource extends PortalResource
{
    protected static ?string $model = Staf::class;

    protected static ?string $slug = 'pejabat-staf';

    protected static ?string $navigationLabel = 'Pejabat & Staf';

    protected static ?string $modelLabel = 'staf';

    protected static ?string $pluralModelLabel = 'Pejabat & Staf';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pejabat / Staf')->schema([
                TextInput::make('kode')->label('Kode staf')->disabledOn('edit')->dehydrated(fn (string $operation) => $operation === 'create')->helperText('Kode tetap sebagai identitas data; nama dapat diperbarui.')->required()->maxLength(100)->unique(ignoreRecord: true),
                TextInput::make('nama')->label('Nama lengkap')->placeholder('Nama belum dipublikasikan')->maxLength(255),
                Select::make('jabatan_id')->label('Jabatan')->relationship('jabatan', 'nama', modifyQueryUsing: fn (Builder $query) => $query->with('unitKerja'))
                    ->getOptionLabelFromRecordUsing(fn (Jabatan $record) => $record->nama.' · '.$record->unitKerja->nama)
                    ->helperText('Nama jabatan dan unit dikelola melalui menu masing-masing. Mengedit staf tidak mengganti data jabatan.')->searchable()->preload()->required()->columnSpanFull(),
                Textarea::make('ringkasan')->label('Ringkasan peran staf')->rows(4)->helperText('Kosongkan untuk menggunakan uraian tugas dari jabatan.')->columnSpanFull(),
                FileUpload::make('foto')->label('Foto staf')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->disk('public')->directory('staf-kerjasama')->visibility('public')->maxSize(2048)->columnSpanFull(),
            ])->columns(2)->columnSpanFull(),
            Section::make('Publikasi')->schema([
                Toggle::make('publikasikan_nama')->label('Publikasikan nama & foto')->helperText('Jika dimatikan, situs menampilkan “Nama belum dipublikasikan”.')->default(false),
                Toggle::make('aktif')->label('Tampil di situs')->default(true),
                TextInput::make('urutan')->label('Urutan tampil')->numeric()->integer()->minValue(0)->default(0)->required(),
            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('kode')->label('Kode')->searchable(),
            TextColumn::make('nama')->label('Nama staf')->placeholder('Nama belum diisi')->searchable()->wrap(),
            TextColumn::make('jabatan.nama')->label('Jabatan')->searchable()->wrap(),
            TextColumn::make('jabatan.unitKerja.nama')->label('Unit kerja')->searchable()->wrap(),
            ToggleColumn::make('publikasikan_nama')->label('Nama publik'),
            ToggleColumn::make('aktif')->label('Tampil'),
        ];
    }

    protected static function filters(): array
    {
        return [SelectFilter::make('jabatan_id')->label('Jabatan')->relationship('jabatan', 'nama')];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListStafs::route('/'), 'create' => Pages\CreateStaf::route('/create'), 'edit' => Pages\EditStaf::route('/{record}/edit')];
    }
}
