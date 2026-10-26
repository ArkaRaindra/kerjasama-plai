<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSitus extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['email_contoh' => 'boolean', 'jadwal_seleksi' => 'array'];
    }
}
