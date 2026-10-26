<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HalamanBiro extends Model
{
    public const HALAMAN_KERJASAMA = [
        'kerjasama.profil.tentang-biro' => 'Tentang Biro',
        'kerjasama.profil.visi-misi' => 'Visi & Misi',
        'kerjasama.profil.tugas-fungsi' => 'Mandat & Tata Kelola',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['bagian' => 'array'];
    }
}
