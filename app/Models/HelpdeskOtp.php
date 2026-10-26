<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpdeskOtp extends Model
{
    public const MAX_ATTEMPTS = 5;

    public const TTL_MINUTES = 10;

    protected $fillable = [
        'helpdesk_laporan_id',
        'kode_hash',
        'expires_at',
        'attempts',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(HelpdeskLaporan::class, 'helpdesk_laporan_id');
    }

    public function masihBerlaku(): bool
    {
        return $this->used_at === null
            && $this->attempts < self::MAX_ATTEMPTS
            && $this->expires_at->isFuture();
    }
}
