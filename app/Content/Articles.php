<?php

namespace App\Content;

use App\Models\Publikasi;

class Articles
{
    public static function all(): array
    {
        return KerjasamaCms::publications('pengumuman');
    }

    public static function find(string $slug): ?array
    {
        return Publikasi::where('portal_kerjasama', true)->published()->where('slug', $slug)->first()?->toArticle();
    }
}
