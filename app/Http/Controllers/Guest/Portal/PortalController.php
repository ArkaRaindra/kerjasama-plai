<?php

namespace App\Http\Controllers\Guest\Portal;

use App\Content\Articles;
use App\Content\Kerjasama;
use App\Content\Navigation;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Renders the partnership portal and its published articles. */
class PortalController extends Controller
{
    /**
     * Section landing page, e.g. /tentang.
     */
    public function section(string $section): View
    {
        $definition = Navigation::find($section) ?? abort(404, 'Seksi tidak ditemukan.');

        return view('Kerjasama.section', ['section' => $definition, 'meta' => $this->meta($definition['label'], $definition['summary'])]);
    }

    /**
     * Child page inside a section, e.g. /tentang/profil.
     */
    public function page(string $section, string $slug): View
    {
        $definition = Navigation::find($section) ?? abort(404, 'Seksi tidak ditemukan.');

        if ($content = Kerjasama::page($section.'.'.$slug)) {
            return view('Kerjasama.page', [
                'section' => $definition,
                'page' => collect($definition['children'])->firstWhere('slug', $slug),
                'content' => $content,
                'meta' => $this->meta($content['hero']['title'], $content['summary']),
            ]);
        }

        abort(404, 'Halaman tidak ditemukan.');
    }

    /**
     * Published partnership article, e.g. /informasi/berita/contoh-tampilan.
     */
    public function article(string $artikel): View
    {
        $definition = Navigation::find('informasi') ?? abort(404, 'Seksi tidak ditemukan.');
        $article = Articles::find($artikel) ?? abort(404, 'Berita tidak ditemukan.');

        return view('Portal.parts.article', [
            'section' => $definition,
            'article' => $article,
            'related' => collect(\App\Content\KerjasamaCms::publications('pengumuman'))->reject(fn ($item) => $item['slug'] === $artikel)->take(2)->values()->all(),
            'meta' => $this->meta(
                $article['title'].' | Berita',
                $article['excerpt'] ?? '',
            ),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function meta(string $title, string $description): array
    {
        return [
            'title' => $title.' | Bisnis & Kerja Sama PLAI BMD',
            'description' => rtrim(mb_substr(trim(strip_tags($description)), 0, 290), ' ,.'),
        ];
    }
}
