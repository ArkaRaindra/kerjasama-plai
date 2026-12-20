<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahapanKerjasama extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'urutan' => 'integer'];
    }

    public function kerjasama(): BelongsTo
    {
        return $this->belongsTo(Kerjasama::class);
    }
}
