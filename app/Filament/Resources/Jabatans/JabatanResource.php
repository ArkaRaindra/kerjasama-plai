<?php

namespace App\Filament\Resources\Jabatans;

use App\Filament\Support\PortalResource;
use App\Models\Jabatan;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class JabatanResource extends PortalResource
{
    protected static ?string $model = Jabatan::class;

    protected static ?string $slug = 'jabatans';

    protected static ?string $navigationLabel = 'Jabatan';

    protected static ?string $modelLabel = 'jabatan';

    protected static ?string $pluralModelLabel = 'Jabatan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Jabatan')->description('Daftar jabatan tetap. Pilih pemegang jabatannya melalui menu Pejabat & Staf.')->schema([
                TextInput::make('kode')->label('Kode jabatan')->disabledOn('edit')->dehydrated(fn (string $operation) => $operation === 'create')->helperText('Kode tetap sebagai identitas data; nama dapat diperbarui.')->required()->maxLength(100)->unique(ignoreRecord: true),
                TextInput::make('nama')->label('Nama jabatan')->required()->maxLength(255)->rules(fn (Get $get, ?Jabatan $record) => [Rule::unique('jabatans', 'nama')->where('unit_kerja_id', $get('unit_kerja_id'))->ignore($record?->id)]),
                Select::make('unit_kerja_id')->label('Unit kerja')->relationship('unitKerja', 'nama')->searchable()->preload()->required()->columnSpanFull(),
                Textarea::make('uraian')->label('Uraian tugas')->rows(5)->columnSpanFull(),
            ])->columns(2)->columnSpanFull(),
            Section::make('Tampilan di Situs')->schema([
                TextInput::make('urutan')->label('Urutan')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('tampil_struktur')->label('Tampilkan di struktur organisasi')->default(false),
                Toggle::make('aktif')->label('Jabatan aktif')->default(true),
            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('kode')->label('Kode')->searchable(),
            TextColumn::make('nama')->label('Jabatan')->searchable()->sortable()->wrap(),
            TextColumn::make('unitKerja.nama')->label('Unit kerja')->searchable()->wrap(),
            TextColumn::make('stafs_count')->label('Jumlah staf')->counts('stafs'),
            ToggleColumn::make('tampil_struktur')->label('Struktur'),
            ToggleColumn::make('aktif')->label('Aktif'),
        ];
    }

    protected static function filters(): array
    {
        return [SelectFilter::make('unit_kerja_id')->label('Unit kerja')->relationship('unitKerja', 'nama')];
    }

    public static function canDelete(Model $record): bool
    {
        return ! $record->stafs()->exists();
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return static::canDelete($record)
            ? parent::getDeleteAuthorizationResponse($record)
            : Response::deny('Data ini masih digunakan atau merupakan pengaturan tetap.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJabatans::route('/'),
            'create' => Pages\CreateJabatan::route('/create'),
            'edit' => Pages\EditJabatan::route('/{record}/edit'),
        ];
    }
}
