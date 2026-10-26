<?php

namespace App\Filament\Resources\Publikasi;

use App\Filament\Support\PortalResource;
use App\Filament\Support\ScopesKerjasamaContent;
use App\Models\Publikasi;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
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
use Filament\Tables\Filters\TernaryFilter;

class PublikasiResource extends PortalResource
{
    use ScopesKerjasamaContent;

    protected static ?string $slug = 'pengumuman-agenda';

    protected static ?string $model = Publikasi::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengumuman & Agenda';

    protected static ?string $modelLabel = 'pengumuman & agenda';

    protected static ?string $pluralModelLabel = 'Pengumuman & Agenda';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Isi & Publikasi')->schema([

                Select::make('jenis')->label('Jenis')->options(['pengumuman' => 'Pengumuman', 'agenda' => 'Agenda'])->default('pengumuman')->required()->live(),
                TextInput::make('judul')->label('Judul')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('slug')->label('Alamat singkat')->helperText('Huruf kecil, angka, dan tanda hubung. Contoh: pelatihan-industri.')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(200)->unique(ignoreRecord: true),
                TextInput::make('kategori')->label('Kategori')->maxLength(255),
                Textarea::make('ringkasan')->label('Ringkasan')->maxLength(1000)->rows(3)->columnSpanFull(),
                Textarea::make('isi')->label('Isi pengumuman / agenda')->helperText('Pisahkan paragraf dengan satu baris kosong.')->required()->rows(10)->columnSpanFull(),
                TextInput::make('penulis')->label('Sumber / bagian')->default('Biro Bisnis dan Kerja Sama')->required()->maxLength(255),
                DatePicker::make('tanggal')->label('Tanggal publikasi')->default(today())->required()->helperText('Konten bertanggal mendatang muncul otomatis pada tanggal tersebut.'),
                DateTimePicker::make('mulai')->label('Kegiatan dimulai')->seconds(false)->required(fn (Get $get) => $get('jenis') === 'agenda')->visible(fn (Get $get) => $get('jenis') === 'agenda'),
                DateTimePicker::make('selesai')->label('Kegiatan selesai')->seconds(false)->afterOrEqual('mulai')->visible(fn (Get $get) => $get('jenis') === 'agenda'),
                TextInput::make('peserta')->label('Peserta')->maxLength(255)->visible(fn (Get $get) => $get('jenis') === 'agenda'),
                TextInput::make('koordinator')->label('Koordinator / bagian')->maxLength(255)->visible(fn (Get $get) => $get('jenis') === 'agenda'),
                Toggle::make('contoh')->label('Tandai sebagai data contoh')->default(false),
                Toggle::make('terbit')->label('Terbitkan di situs')->default(false),

            ])->columns(2)->columnSpanFull(),
        ])->columns(1);
    }

    protected static function columns(): array
    {
        return [TextColumn::make('judul')->label('Judul')->searchable()->wrap(),
            TextColumn::make('jenis')->label('Jenis')->badge(),
            TextColumn::make('tanggal')->label('Tanggal publikasi')->date('d M Y')->sortable(),
            ToggleColumn::make('terbit')->label('Terbit'), ];
    }

    protected static function filters(): array
    {
        return [SelectFilter::make('jenis')->label('Jenis')->options(['pengumuman' => 'Pengumuman', 'agenda' => 'Agenda']), TernaryFilter::make('terbit')->label('Terbit')];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePublikasi::route('/'),
            'create' => Pages\CreatePublikasi::route('/create'),
            'edit' => Pages\EditPublikasi::route('/{record}/edit'),
        ];
    }
}
