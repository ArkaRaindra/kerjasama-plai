<?php

namespace App\Content;

use App\Models\Dokumen;
use App\Models\Faq;
use App\Models\HalamanBiro;
use App\Models\PengaturanSitus;
use App\Models\Publikasi;
use Illuminate\Support\Facades\Storage;

final class KerjasamaCms
{
    public static function ready(): bool
    {
        return PengaturanSitus::where('portal_kerjasama', true)->exists();
    }

    public static function contact(): array
    {
        $contact = Kerjasama::defaultContact();
        $settings = PengaturanSitus::where('portal_kerjasama', true)->first();
        if (! $settings) {
            return $contact;
        }

        return array_replace($contact, [
            'email' => filled($settings->email) ? $settings->email : $contact['email'],
            'email_humas' => $contact['email_humas'],
            'phone' => $settings->telepon,
            'address' => $settings->alamat,
            'days' => $settings->hari_layanan ?: 'Jam layanan',
            'hours' => filled($settings->hari_layanan) ? substr($settings->jam_buka, 0, 5).'–'.substr($settings->jam_tutup, 0, 5).' WIB' : 'Menunggu publikasi sekretariat',
            'description' => $settings->deskripsi_footer,
            'example' => filled($settings->email) ? $settings->email_contoh : $contact['example'],
            'logo' => $settings->logo && Storage::disk('public')->exists($settings->logo) ? Storage::disk('public')->url($settings->logo) : $contact['logo'],
        ]);
    }

    public static function faq(bool $home = false): array
    {
        $query = Faq::where('portal_kerjasama', true);
        if (! self::ready() && ! (clone $query)->exists()) {
            return Kerjasama::defaultFaq();
        }

        return $query->where('terbit', true)->when($home, fn ($q) => $q->where('beranda', true))
            ->orderBy('urutan')->orderBy('id')->get()->map->toQuestion()->all();
    }

    public static function documents(): array
    {
        $query = Dokumen::where('portal_kerjasama', true);
        if (! self::ready() && ! (clone $query)->exists()) {
            return Kerjasama::defaultDocuments();
        }

        return $query->where('terbit', true)->orderBy('urutan')->orderBy('id')->get()->map->toCard()->all();
    }

    public static function publications(string $type): array
    {
        return Publikasi::where('portal_kerjasama', true)->published()->where('jenis', $type)
            ->orderByDesc('tanggal')->orderByDesc('id')->get()->map(function (Publikasi $post): array {
                return array_merge($post->toArticle(), [
                    'start' => $post->mulai?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y, H:i').' WIB',
                    'end' => $post->selesai?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y, H:i').' WIB',
                    'participants' => $post->peserta, 'coordinator' => $post->koordinator,
                ]);
            })->all();
    }

    public static function page(string $key, array $content): array
    {
        $page = HalamanBiro::where('portal_kerjasama', true)->where('kunci', 'kerjasama.'.$key)->first();
        if ($page) {
            $content['hero']['title'] = $page->judul;
            $content['summary'] = $page->deskripsi;
            $content['intro'] = $page->pengantar;
            $content['blocks'] = $page->bagian ?? [];
        }

        if (in_array($key, ['informasi.agenda', 'informasi.pengumuman'], true)) {
            $content['blocks'] = [];
        }

        return $content;
    }
}
