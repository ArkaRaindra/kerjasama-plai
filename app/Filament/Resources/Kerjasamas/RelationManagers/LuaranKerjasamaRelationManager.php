<?php

namespace App\Filament\Resources\Kerjasamas\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LuaranKerjasamaRelationManager extends RelationManager
{
    protected static string $relationship = 'luarans';

    protected static ?string $title = 'Luaran Kerja Sama';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')->label('Judul luaran')->required()->maxLength(255),
            TextInput::make('jenis')->label('Jenis luaran')->placeholder('Contoh: Laporan, Prototipe, Publikasi')->maxLength(255),
            Textarea::make('deskripsi')->label('Keterangan')->rows(3)->columnSpanFull(),
            DatePicker::make('tanggal')->label('Tanggal luaran'),
            TextInput::make('url')->label('Tautan luaran')->url()->maxLength(255),
            TextInput::make('dokumentasi_url')->label('Tautan dokumentasi')->url()->maxLength(255)->helperText('Opsional, misalnya tautan foto kegiatan atau dokumentasi produk.'),
            TextInput::make('urutan')->label('Urutan')->numeric()->integer()->minValue(0)->default(0)->required(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('judul')->label('Luaran')->searchable()->wrap(),
                TextColumn::make('jenis')->label('Jenis')->badge(),
                TextColumn::make('tanggal')->label('Tanggal')->date('d M Y'),
            ])
            ->defaultSort('urutan')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
