<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['terbit' => 'boolean', 'beranda' => 'boolean', 'urutan' => 'integer'];
    }

    public function toQuestion(): array
    {
        return ['category' => $this->kategori, 'question' => $this->pertanyaan, 'answer' => $this->jawaban];
    }
}
