<?php

namespace App\Filament\Resources\PengaturanSitus;

use App\Filament\Support\PortalResource;
use App\Filament\Support\ScopesKerjasamaContent;
use App\Models\PengaturanSitus;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class PengaturanSitusResource extends PortalResource
{
    use ScopesKerjasamaContent;

    protected static ?string $slug = 'pengaturan-situs';

    protected static ?string $model = PengaturanSitus::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $modelLabel = 'pengaturan situs';

    protected static ?string $pluralModelLabel = 'Pengaturan Situs';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas & Layanan Biro')->schema([

                TextInput::make('email')->label('Email biro')->email()->maxLength(255),
                Toggle::make('email_contoh')->label('Email masih berupa contoh')->default(false),
                TextInput::make('telepon')->label('Nomor telepon')->tel()->maxLength(50),
                Textarea::make('alamat')->label('Alamat')->required()->rows(3)->columnSpanFull(),
                TextInput::make('hari_layanan')->label('Hari layanan')->helperText('Kosongkan jika jam layanan belum dipublikasikan.')->maxLength(100),
                TimePicker::make('jam_buka')->label('Jam buka (WIB)')->seconds(false)->required(),
                TimePicker::make('jam_tutup')->label('Jam tutup (WIB)')->seconds(false)->after('jam_buka')->required(),
                FileUpload::make('logo')->label('Logo situs')->image()->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])->disk('public')->directory('identitas-kerjasama')->visibility('public')->maxSize(2048),
                Textarea::make('deskripsi_footer')->label('Deskripsi footer')->required()->rows(3)->columnSpanFull(),


            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [TextColumn::make('email')->label('Email biro'), TextColumn::make('hari_layanan')->label('Hari layanan'), TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i')];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return static::canDelete($record)
            ? parent::getDeleteAuthorizationResponse($record)
            : Response::deny('Data ini masih digunakan atau merupakan pengaturan tetap.');
    }

    public static function getCreateAuthorizationResponse(): Response
    {
        return Response::deny('Data ini sudah tersedia dan dapat diedit.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePengaturanSitus::route('/'),
            'edit' => Pages\EditPengaturanSitus::route('/{record}/edit'),
        ];
    }
}
