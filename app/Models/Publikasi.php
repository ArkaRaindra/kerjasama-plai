<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Publikasi extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'mulai' => 'datetime', 'selesai' => 'datetime', 'terbit' => 'boolean', 'contoh' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('terbit', true)->where('contoh', false)->whereDate('tanggal', '<=', today());
    }

    public function toArticle(): array
    {
        return [
            'slug' => $this->slug, 'title' => $this->judul, 'excerpt' => $this->ringkasan,
            'category' => $this->kategori, 'date' => $this->tanggal->locale('id')->translatedFormat('j F Y'),
            'author' => $this->penulis, 'paragraphs' => preg_split('/\R\s*\R/', trim($this->isi)),
            'example' => $this->contoh,
        ];
    }
}
