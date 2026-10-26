<?php

namespace App\Filament\Resources\Faq;

use App\Filament\Support\PortalResource;
use App\Filament\Support\ScopesKerjasamaContent;
use App\Models\Faq;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;

class FaqResource extends PortalResource
{
    use ScopesKerjasamaContent;

    protected static ?string $slug = 'faq';

    protected static ?string $model = Faq::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Pertanyaan Umum (FAQ)';

    protected static ?string $modelLabel = 'pertanyaan umum (faq)';

    protected static ?string $pluralModelLabel = 'Pertanyaan Umum (FAQ)';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pertanyaan & Jawaban')->schema([

                TextInput::make('pertanyaan')->label('Pertanyaan')->required()->maxLength(255)->unique(ignoreRecord: true)->columnSpanFull(),
                TextInput::make('kategori')->label('Kategori')->maxLength(255),
                Textarea::make('jawaban')->label('Jawaban')->required()->rows(6)->columnSpanFull(),
                TextInput::make('urutan')->label('Urutan tampil')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('beranda')->label('Tampilkan juga di beranda')->default(false),
                Toggle::make('terbit')->label('Tampil di situs')->default(false),

            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [TextColumn::make('pertanyaan')->label('Pertanyaan')->searchable()->wrap(),
            TextColumn::make('kategori')->label('Kategori'),
            ToggleColumn::make('beranda')->label('Beranda'),
            ToggleColumn::make('terbit')->label('Tampil'), ];
    }

    protected static function filters(): array
    {
        return [TernaryFilter::make('terbit')->label('Tampil'), TernaryFilter::make('beranda')->label('Beranda')];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageFaq::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
