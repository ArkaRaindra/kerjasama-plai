<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DokumenBiro\DokumenBiroResource;
use App\Filament\Resources\Publikasi\PublikasiResource;
use App\Models\Dokumen;
use App\Models\HelpdeskLaporan;
use App\Models\Publikasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanBiro extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected ?string $heading = 'Layanan & konten biro';

    protected ?string $description = 'Klik ringkasan untuk membuka daftar yang perlu dikelola.';

    protected function getStats(): array
    {
        return [
            Stat::make('Pengajuan baru', HelpdeskLaporan::query()->where('status', HelpdeskLaporan::BARU)->count())->description('Belum ditindaklanjuti')->color('warning')->url(route('filament.admin.resources.helpdesk-laporan.index')),
            Stat::make('Sedang ditangani', HelpdeskLaporan::query()->whereIn('status', [HelpdeskLaporan::DIPROSES, HelpdeskLaporan::MENUNGGU_INFORMASI])->count())->description('Proses dan menunggu informasi')->url(route('filament.admin.resources.helpdesk-laporan.index')),
            Stat::make('Pengumuman terbit', Publikasi::query()->where('portal_kerjasama', true)->published()->where('jenis', 'pengumuman')->count())->description('Sudah tampil di situs')->color('success')->url(PublikasiResource::getUrl()),
            Stat::make('Draft informasi', Publikasi::query()->where('portal_kerjasama', true)->where('terbit', false)->count())->description('Perlu diperiksa sebelum terbit')->url(PublikasiResource::getUrl()),
            Stat::make('Agenda terbit', Publikasi::query()->where('portal_kerjasama', true)->published()->where('jenis', 'agenda')->count())->description('Agenda yang dipublikasikan')->url(PublikasiResource::getUrl()),
            Stat::make('Dokumen tanpa berkas', Dokumen::query()->where('portal_kerjasama', true)->where('terbit', true)->get()->filter(fn ($item) => ! $item->berkasUrl())->count())->description('Tampil sebagai Belum tersedia')->url(DokumenBiroResource::getUrl()),
        ];
    }
}
