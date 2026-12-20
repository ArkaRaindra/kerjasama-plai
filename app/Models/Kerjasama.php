<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kerjasama extends Model
{
    public const STATUS_DALAM_PROSES = 'dalam_proses';

    public const STATUS_BERJALAN = 'berjalan';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS = [
        self::STATUS_DALAM_PROSES => 'Dalam proses',
        self::STATUS_BERJALAN => 'Berjalan',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    public const JENIS = [
        'mou' => 'MoU',
        'pks' => 'PKS',
        'moa' => 'MoA',
        'implementasi' => 'Implementasi',
        'lainnya' => 'Lainnya',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'terbit' => 'boolean',
            'contoh' => 'boolean',
            'sudah_menghasilkan_produk' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    public function tahapans(): HasMany
    {
        return $this->hasMany(TahapanKerjasama::class)->orderBy('urutan')->orderBy('id');
    }

    public function luarans(): HasMany
    {
        return $this->hasMany(LuaranKerjasama::class)->orderBy('urutan')->orderBy('id');
    }

    /**
     * Published, non-example cooperation that is official or running.
     */
    public function scopePublik(Builder $query): Builder
    {
        return $query->where('terbit', true)
            ->where('contoh', false)
            ->whereIn('status', [self::STATUS_BERJALAN, self::STATUS_SELESAI])
            ->whereHas('mitra', fn (Builder $mitra) => $mitra->where('terbit', true)->where('contoh', false));
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? (string) $this->status;
    }

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? (string) $this->jenis;
    }

    public function periodeLabel(): ?string
    {
        if (! $this->tanggal_mulai) {
            return null;
        }

        $mulai = $this->tanggal_mulai->locale('id')->translatedFormat('j F Y');
        if ($this->tanggal_selesai) {
            return $mulai.' – '.$this->tanggal_selesai->locale('id')->translatedFormat('j F Y');
        }

        return $mulai.' – sekarang';
    }

    public function durasiLabel(): ?string
    {
        if (! $this->tanggal_mulai) {
            return null;
        }

        $selesai = $this->tanggal_selesai ?? now();
        if ($selesai->lt($this->tanggal_mulai)) {
            return null;
        }

        $diff = $this->tanggal_mulai->diff($selesai);
        $parts = [];
        if ($diff->y > 0) {
            $parts[] = $diff->y.' tahun';
        }
        if ($diff->m > 0) {
            $parts[] = $diff->m.' bulan';
        }

        return $parts === [] ? 'Kurang dari 1 bulan' : implode(' ', $parts);
    }

    public function dokumenPerjanjianLabel(): ?string
    {
        $jenis = $this->jenisLabel();
        if (blank($jenis) && blank($this->nomor)) {
            return null;
        }

        return trim($jenis.($this->nomor ? ' Nomor '.$this->nomor : ''));
    }

    public function statusProdukLabel(): string
    {
        return $this->sudah_menghasilkan_produk ? 'Sudah menghasilkan produk' : 'Belum menghasilkan produk';
    }
}
