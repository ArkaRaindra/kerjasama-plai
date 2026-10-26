<?php

namespace App\Filament\Resources\HalamanBiro;

use App\Filament\Support\PortalResource;
use App\Filament\Support\ScopesKerjasamaContent;
use App\Models\HalamanBiro;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class HalamanBiroResource extends PortalResource
{
    use ScopesKerjasamaContent;

    protected static ?string $slug = 'profil-biro';

    protected static ?string $model = HalamanBiro::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Profil Biro';

    protected static ?string $modelLabel = 'profil biro';

    protected static ?string $pluralModelLabel = 'Profil Biro';

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Isi Profil Biro')->schema([

                Select::make('kunci')->label('Halaman')->options(HalamanBiro::HALAMAN_KERJASAMA)->disabled()->dehydrated(false),
                TextInput::make('judul')->label('Judul halaman')->required()->maxLength(255)->columnSpanFull(),
                Textarea::make('deskripsi')->label('Deskripsi')->required()->rows(3)->columnSpanFull(),
                Textarea::make('pengantar')->label('Pengantar')->rows(4)->columnSpanFull(),
                Repeater::make('bagian')->label('Isi halaman')->addable(false)->deletable(false)->reorderable(false)->collapsible()->columnSpanFull()->schema([
                    Hidden::make('type'), Hidden::make('layout'), Hidden::make('alertTone'), Hidden::make('icon'),
                    TextInput::make('heading')->label('Judul bagian')->maxLength(255)->visible(fn (Get $get) => in_array($get('type'), ['prose', 'cards'], true)),
                    TextInput::make('label')->label('Label bagian')->maxLength(255)->visible(fn (Get $get) => in_array($get('type'), ['prose', 'cards'], true)),
                    Textarea::make('intro')->label('Pengantar bagian')->visible(fn (Get $get) => in_array($get('type'), ['prose', 'cards'], true)),
                    TextInput::make('title')->label('Judul catatan')->visible(fn (Get $get) => $get('type') === 'alert'),
                    Repeater::make('paragraphs')->label('Paragraf')->simple(Textarea::make('text')->required())->visible(fn (Get $get) => in_array($get('type'), ['prose', 'alert'], true)),
                    Repeater::make('bullets')->label('Butir daftar')->simple(Textarea::make('text')->required())->visible(fn (Get $get) => $get('type') === 'prose'),
                    Textarea::make('quote')->label('Kutipan / visi')->visible(fn (Get $get) => $get('type') === 'quote'),
                    TextInput::make('attribution')->label('Sumber kutipan')->visible(fn (Get $get) => $get('type') === 'quote'),
                    TextInput::make('role')->label('Keterangan kutipan')->visible(fn (Get $get) => $get('type') === 'quote'),
                    Repeater::make('items')->label('Kartu informasi')->schema([
                        Hidden::make('icon'), Hidden::make('url'), Hidden::make('linkLabel'),
                        TextInput::make('title')->label('Judul')->required()->maxLength(255),
                        Textarea::make('text')->label('Isi')->required()->rows(3),
                    ])->visible(fn (Get $get) => $get('type') === 'cards'),
                ]),

            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [TextColumn::make('judul')->label('Halaman')->searchable(), TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i')];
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
            'index' => Pages\ManageHalamanBiro::route('/'),
            'edit' => Pages\EditHalamanBiro::route('/{record}/edit'),
        ];
    }
}
