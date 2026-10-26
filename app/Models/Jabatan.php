<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    public const STRUKTUR = 'struktur';

    public const PEJABAT = 'pejabat';

    protected $fillable = ['kode', 'nama', 'unit_kerja_id', 'uraian', 'urutan', 'tampil_struktur', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'tampil_struktur' => 'boolean', 'urutan' => 'integer'];
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function stafs(): HasMany
    {
        return $this->hasMany(Staf::class)->orderBy('urutan')->orderBy('id');
    }

    public static function listed(string $penempatan = self::STRUKTUR): array
    {
        if ($penempatan === self::PEJABAT) {
            return Staf::listed();
        }

        return static::query()->with(['unitKerja', 'stafs' => fn ($query) => $query->where('aktif', true)])
            ->where('aktif', true)->where('tampil_struktur', true)
            ->whereHas('unitKerja', fn ($query) => $query->where('aktif', true))
            ->orderBy('urutan')->orderBy('id')->get()->map(fn (self $position) => [
                'role' => $position->nama,
                'name' => $position->stafs->first()?->publicName() ?? 'Nama belum dipublikasikan',
                'division' => $position->unitKerja->nama,
                'text' => $position->uraian,
                'image' => null,
            ])->all();
    }
}
