<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class DokumenForm
{
    /**
     * @return array<int, Hidden|TextInput|Textarea|Select|FileUpload|Toggle>
     */
    public static function components(string $jenis, string $directory): array
    {
        return [
            Hidden::make('jenis')
                ->default($jenis),
            TextInput::make('judul')
                ->label('Judul')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            TextInput::make('kategori')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('nomor')
                ->label('Nomor')
                ->maxLength(255),
            Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(3)
                ->columnSpanFull(),
            TextInput::make('tanggal')
                ->label('Tanggal atau versi')
                ->placeholder('Versi menyusul')
                ->maxLength(255),
            Select::make('format')
                ->label('Format')
                ->options([
                    'PDF' => 'PDF',
                    'DOC' => 'DOC',
                    'DOCX' => 'DOCX',
                    'XLS' => 'XLS',
                    'XLSX' => 'XLSX',
                ])
                ->default('PDF')
                ->required()
                ->native(false),
            FileUpload::make('berkas')
                ->label('Berkas')
                ->disk('public')
                ->directory($directory)
                ->visibility('public')
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->maxSize(10240)
                ->columnSpanFull(),
            TextInput::make('urutan')
                ->label('Urutan')
                ->numeric()
                ->integer()
                ->minValue(0)
                ->default(0)
                ->required(),
            Toggle::make('terbit')
                ->label('Tampil di situs')
                ->default(true),
        ];
    }
}
