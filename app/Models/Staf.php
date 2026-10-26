<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Staf extends Model
{
    protected $fillable = ['kode', 'nama', 'jabatan_id', 'foto', 'ringkasan', 'publikasikan_nama', 'aktif', 'urutan'];

    protected function casts(): array
    {
        return ['publikasikan_nama' => 'boolean', 'aktif' => 'boolean', 'urutan' => 'integer'];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function publicName(): string
    {
        return $this->publikasikan_nama && filled($this->nama) ? $this->nama : 'Nama belum dipublikasikan';
    }

    public function toMember(): array
    {
        return [
            'role' => $this->jabatan->nama, 'name' => $this->publicName(),
            'division' => $this->jabatan->unitKerja->nama,
            'text' => $this->ringkasan ?: $this->jabatan->uraian,
            'image' => $this->publikasikan_nama && $this->foto && Storage::disk('public')->exists($this->foto) ? Storage::disk('public')->url($this->foto) : null,
        ];
    }

    public static function listed(): array
    {
        return static::query()->with('jabatan.unitKerja')->where('aktif', true)
            ->whereHas('jabatan', fn ($query) => $query->where('aktif', true)->whereHas('unitKerja', fn ($unit) => $unit->where('aktif', true)))
            ->orderBy('urutan')->orderBy('id')->get()->map->toMember()->all();
    }
}
