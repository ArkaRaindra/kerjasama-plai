<?php

namespace App\Filament\Resources\UnitKerjas;

use App\Filament\Support\PortalResource;
use App\Models\UnitKerja;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class UnitKerjaResource extends PortalResource
{
    protected static ?string $model = UnitKerja::class;

    protected static ?string $slug = 'unit-kerja';

    protected static ?string $navigationLabel = 'Unit Kerja';

    protected static ?string $modelLabel = 'unit kerja';

    protected static ?string $pluralModelLabel = 'Unit Kerja';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Unit Kerja')->description('Unit menjadi pengelompokan tetap bagi jabatan dan staf.')->schema([
                TextInput::make('kode')->label('Kode unit')->disabledOn('edit')->dehydrated(fn (string $operation) => $operation === 'create')->helperText('Kode tetap sebagai identitas data; nama dapat diperbarui.')->required()->maxLength(80)->unique(ignoreRecord: true),
                TextInput::make('nama')->label('Nama unit kerja')->required()->maxLength(255)->unique(ignoreRecord: true),
                Textarea::make('deskripsi')->label('Deskripsi')->rows(4)->columnSpanFull(),
                TextInput::make('urutan')->label('Urutan')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('aktif')->label('Unit aktif')->default(true),
            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('kode')->label('Kode')->searchable(),
            TextColumn::make('nama')->label('Unit kerja')->searchable()->sortable()->wrap(),
            TextColumn::make('jabatans_count')->label('Jumlah jabatan')->counts('jabatans'),
            ToggleColumn::make('aktif')->label('Aktif'),
        ];
    }

    public static function canDelete(Model $record): bool
    {
        return ! $record->jabatans()->exists();
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return static::canDelete($record)
            ? parent::getDeleteAuthorizationResponse($record)
            : Response::deny('Data ini masih digunakan atau merupakan pengaturan tetap.');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListUnitKerjas::route('/'), 'create' => Pages\CreateUnitKerja::route('/create'), 'edit' => Pages\EditUnitKerja::route('/{record}/edit')];
    }
}
