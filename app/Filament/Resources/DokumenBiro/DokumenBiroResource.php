<?php

namespace App\Filament\Resources\DokumenBiro;

use App\Filament\Forms\DokumenForm;
use App\Filament\Support\PortalResource;
use App\Filament\Support\ScopesKerjasamaContent;
use App\Models\Dokumen;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

class DokumenBiroResource extends PortalResource
{
    use ScopesKerjasamaContent;

    protected static ?string $model = Dokumen::class;

    protected static ?string $slug = 'dokumen-biro';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Dokumen & Formulir';

    protected static ?string $modelLabel = 'dokumen biro';

    protected static ?string $pluralModelLabel = 'Dokumen & Formulir';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    public static function form(Schema $schema): Schema
    {
        $fields = array_filter(DokumenForm::components(Dokumen::PANDUAN, 'dokumen/kerjasama'), fn ($field) => ! in_array($field->getName(), ['jenis', 'kategori'], true));

        return $schema->components([
            Section::make('Informasi Dokumen')->schema([
                TextInput::make('slug')->label('Kode dokumen')->helperText('Kode tetap untuk menghubungkan dokumen ke layanan terkait.')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(200)->unique(ignoreRecord: true),
                Select::make('jenis')->label('Jenis')->options([Dokumen::PANDUAN => 'Pedoman / SOP / Kebijakan', Dokumen::FORMULIR => 'Formulir'])->required()->default(Dokumen::PANDUAN),
                Select::make('kategori')->label('Kategori')->options(['Panduan' => 'Panduan', 'Formulir' => 'Formulir / Proposal', 'Perjanjian' => 'MoU / PKS', 'Katalog' => 'Katalog Layanan'])->required(),
                ...array_values($fields),
            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('judul')->label('Dokumen')->searchable()->wrap(),
            TextColumn::make('kategori')->label('Kategori')->badge(),
            TextColumn::make('berkas')->label('Berkas')->getStateUsing(fn (Dokumen $record) => $record->berkasUrl() ? 'Tersedia' : 'Belum tersedia')->badge(),
            ToggleColumn::make('terbit')->label('Tampil'),
        ];
    }

    protected static function filters(): array
    {
        return [SelectFilter::make('jenis')->label('Jenis')->options([Dokumen::PANDUAN => 'Pedoman / SOP', Dokumen::FORMULIR => 'Formulir']), TernaryFilter::make('terbit')->label('Tampil')];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDokumenBiro::route('/'),
            'create' => Pages\CreateDokumenBiro::route('/create'),
            'edit' => Pages\EditDokumenBiro::route('/{record}/edit'),
        ];
    }
}
