<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dokumen extends Model
{
    public const PANDUAN = 'panduan';

    public const FORMULIR = 'formulir';

    protected $fillable = [
        'jenis',
        'slug',
        'portal_kerjasama',
        'judul',
        'kategori',
        'deskripsi',
        'nomor',
        'tanggal',
        'format',
        'berkas',
        'urutan',
        'terbit',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'portal_kerjasama' => 'boolean',
            'terbit' => 'boolean',
        ];
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    public static function published(string $jenis): array
    {
        return static::query()
            ->where('jenis', $jenis)
            ->where('terbit', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(fn (self $dokumen): array => $dokumen->toCard())
            ->all();
    }

    /**
     * @return array<string, string|null>
     */
    public function toCard(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->judul,
            'category' => $this->kategori,
            'description' => $this->deskripsi,
            'number' => $this->nomor,
            'date' => $this->tanggal,
            'edition' => $this->tanggal,
            'format' => $this->format ?: 'PDF',
            'url' => $this->berkasUrl(),
            'size' => $this->berkasSize(),
        ];
    }

    public function berkasUrl(): ?string
    {
        if (blank($this->berkas) || ! Storage::disk('public')->exists($this->berkas)) {
            return null;
        }

        return Storage::disk('public')->url($this->berkas);
    }

    public function berkasSize(): ?string
    {
        if (blank($this->berkas) || ! Storage::disk('public')->exists($this->berkas)) {
            return null;
        }

        $bytes = Storage::disk('public')->size($this->berkas);

        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return number_format($bytes / 1048576, 1).' MB';
    }
}
