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

class TahapanKerjasamaRelationManager extends RelationManager
{
    protected static string $relationship = 'tahapans';

    protected static ?string $title = 'Tahapan Kerja Sama';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')->label('Judul tahapan')->required()->maxLength(255),
            Textarea::make('deskripsi')->label('Keterangan')->rows(3)->columnSpanFull(),
            DatePicker::make('tanggal')->label('Tanggal pelaksanaan'),
            TextInput::make('urutan')->label('Urutan')->numeric()->integer()->minValue(0)->default(0)->required(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('judul')->label('Tahapan')->searchable()->wrap(),
                TextColumn::make('tanggal')->label('Tanggal')->date('d M Y'),
                TextColumn::make('deskripsi')->label('Keterangan')->limit(60)->wrap(),
            ])
            ->defaultSort('urutan')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
