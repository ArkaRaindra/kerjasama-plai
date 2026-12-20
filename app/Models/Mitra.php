<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Mitra extends Model
{
    public const KATEGORI = [
        'Industri' => 'Industri',
        'Pemerintah' => 'Pemerintah',
        'Pendidikan' => 'Pendidikan',
        'Asosiasi' => 'Asosiasi',
        'UMKM' => 'UMKM',
        'Lainnya' => 'Lainnya',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'terbit' => 'boolean',
            'contoh' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function kerjasamas(): HasMany
    {
        return $this->hasMany(Kerjasama::class);
    }

    /**
     * Only partners with published, official/ongoing cooperation are shown publicly.
     */
    public function scopePublik(Builder $query): Builder
    {
        return $query->where('terbit', true)
            ->where('contoh', false)
            ->whereHas('kerjasamas', fn (Builder $kerjasama) => $kerjasama->publik());
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null
            && $this->latitude >= -90 && $this->latitude <= 90
            && $this->longitude >= -180 && $this->longitude <= 180;
    }

    public function logoUrl(): ?string
    {
        if (blank($this->logo)) {
            return null;
        }

        if (str_starts_with($this->logo, 'assets/')) {
            return asset($this->logo);
        }

        if (! Storage::disk('public')->exists($this->logo)) {
            return null;
        }

        return Storage::disk('public')->url($this->logo);
    }

    private function publikKerjasamas()
    {
        return $this->relationLoaded('kerjasamas')
            ? $this->kerjasamas
            : $this->kerjasamas()->publik()->orderBy('tanggal_mulai')->orderBy('id')->get();
    }

    public function periodeKerjaSamaLabel(): ?string
    {
        $kerjasamas = $this->publikKerjasamas();
        $mulai = $kerjasamas->pluck('tanggal_mulai')->filter()->sort()->first();
        if (! $mulai) {
            return null;
        }

        $selesai = $kerjasamas->pluck('tanggal_selesai')->filter()->sort()->last();
        $mulaiLabel = $mulai->locale('id')->translatedFormat('j F Y');

        return $selesai
            ? $mulaiLabel.' – '.$selesai->locale('id')->translatedFormat('j F Y')
            : $mulaiLabel.' – sekarang';
    }

    public function durasiKerjaSamaLabel(): ?string
    {
        $kerjasamas = $this->publikKerjasamas();
        $mulai = $kerjasamas->pluck('tanggal_mulai')->filter()->sort()->first();
        if (! $mulai) {
            return null;
        }

        $selesai = $kerjasamas->pluck('tanggal_selesai')->filter()->sort()->last() ?? now();
        if ($selesai->lt($mulai)) {
            return null;
        }

        $diff = $mulai->diff($selesai);
        $parts = [];
        if ($diff->y > 0) {
            $parts[] = $diff->y.' tahun';
        }
        if ($diff->m > 0) {
            $parts[] = $diff->m.' bulan';
        }

        return $parts === [] ? 'Kurang dari 1 bulan' : implode(' ', $parts);
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'slug' => $this->slug,
            'kategori' => $this->kategori,
            'wilayah' => $this->wilayah,
            'alamat' => $this->alamat,
            'deskripsi' => $this->deskripsi,
            'logo' => $this->logoUrl(),
            'website' => $this->website,
            'email' => $this->email,
            'telepon' => $this->telepon,
            'latitude' => $this->hasCoordinates() ? $this->latitude : null,
            'longitude' => $this->hasCoordinates() ? $this->longitude : null,
        ];
    }
}
