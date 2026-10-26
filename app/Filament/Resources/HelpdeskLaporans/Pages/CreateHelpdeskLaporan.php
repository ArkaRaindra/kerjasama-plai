<?php

namespace App\Filament\Resources\HelpdeskLaporans\Pages;

use App\Filament\Resources\HelpdeskLaporans\HelpdeskLaporanResource;
use App\Mail\HelpdeskLaporanDiterima;
use App\Models\HelpdeskLaporan;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CreateHelpdeskLaporan extends CreateRecord
{
    protected static string $resource = HelpdeskLaporanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['kode'] = HelpdeskLaporan::buatKode();
        $data['status'] ??= HelpdeskLaporan::BARU;

        return $data;
    }

    protected function afterCreate(): void
    {
        try {
            Mail::to($this->record->email)->send(new HelpdeskLaporanDiterima($this->record));
        } catch (Throwable $e) {
            report($e);

            Notification::make()
                ->title('Pengajuan tersimpan, tetapi email kode gagal dikirim')
                ->warning()
                ->send();
        }
    }
}
