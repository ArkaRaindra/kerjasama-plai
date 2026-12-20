<?php

namespace App\Http\Controllers\Guest\Portal;

use App\Content\Articles;
use App\Content\Kerjasama as KerjasamaContent;
use App\Content\Navigation;
use App\Http\Controllers\Controller;
use App\Models\Kerjasama as KerjasamaModel;
use App\Models\LuaranKerjasama;
use App\Models\Mitra;
use Illuminate\Http\Request;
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

        if ($section === 'mitra') {
            return $this->mitraIndex(request(), $definition);
        }

        if ($section === 'project') {
            return $this->projectIndex(request(), $definition);
        }

        return view('Kerjasama.section', ['section' => $definition, 'meta' => $this->meta($definition['label'], $definition['summary'])]);
    }

    /**
     * Child page inside a section, e.g. /tentang/profil.
     */
    public function page(string $section, string $slug): View
    {
        $definition = Navigation::find($section) ?? abort(404, 'Seksi tidak ditemukan.');

        if ($content = KerjasamaContent::page($section.'.'.$slug)) {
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

    private function mitraIndex(Request $request, array $definition): View
    {
        $kategori = $request->string('kategori')->toString() ?: null;
        $cari = trim((string) $request->query('cari', ''));

        $mitras = Mitra::query()->publik()
            ->with(['kerjasamas' => fn ($query) => $query->publik()->with(['tahapans', 'luarans'])->orderByDesc('tanggal_mulai')->orderByDesc('id')])
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($cari !== '', fn ($query) => $query->where(function ($query) use ($cari): void {
                $query->where('nama', 'like', '%'.$cari.'%')
                    ->orWhere('wilayah', 'like', '%'.$cari.'%')
                    ->orWhere('deskripsi', 'like', '%'.$cari.'%');
            }))
            ->orderBy('urutan')->orderBy('nama')
            ->get();

        $markers = $mitras->filter->hasCoordinates()
            ->map(fn (Mitra $mitra): array => [
                'name' => $mitra->nama,
                'category' => $mitra->kategori,
                'region' => $mitra->wilayah,
                'lat' => $mitra->latitude,
                'lng' => $mitra->longitude,
                'url' => route('mitra.detail', $mitra->slug),
            ])->values()->all();

        return view('Kerjasama.mitra', [
            'section' => $definition,
            'mitras' => $mitras,
            'markers' => $markers,
            'totalMitra' => $mitras->count(),
            'tanpaKoordinat' => $mitras->reject->hasCoordinates()->count(),
            'kategori' => $kategori,
            'kategoriOptions' => array_values(Mitra::KATEGORI),
            'meta' => $this->meta($definition['label'], $definition['summary']),
        ]);
    }

    public function mitraDetail(string $slug): View
    {
        $definition = Navigation::find('mitra') ?? abort(404, 'Seksi tidak ditemukan.');
        $mitra = Mitra::query()->publik()
            ->where('slug', $slug)
            ->with(['kerjasamas' => fn ($query) => $query->publik()->with(['tahapans', 'luarans'])->orderByDesc('tanggal_mulai')->orderByDesc('id')])
            ->firstOrFail();

        return view('Kerjasama.mitra-detail', [
            'section' => $definition,
            'mitra' => $mitra,
            'meta' => $this->meta($mitra->nama.' | Mitra Kerja Sama', $mitra->deskripsi ?: $definition['summary']),
        ]);
    }

    private function projectIndex(Request $request, array $definition): View
    {
        $status = $request->string('status')->toString() ?: null;
        if (! in_array($status, [KerjasamaModel::STATUS_BERJALAN, KerjasamaModel::STATUS_SELESAI], true)) {
            $status = null;
        }

        $jenis = $request->string('jenis')->toString() ?: null;
        if (! array_key_exists((string) $jenis, KerjasamaModel::JENIS)) {
            $jenis = null;
        }

        $base = KerjasamaModel::query()->publik();
        $bidangOptions = (clone $base)->whereNotNull('bidang')->where('bidang', '!=', '')
            ->distinct()->orderBy('bidang')->pluck('bidang')->values()->all();
        $bidang = $request->string('bidang')->toString() ?: null;
        if (! in_array($bidang, $bidangOptions, true)) {
            $bidang = null;
        }

        $cari = trim((string) $request->query('cari', ''));

        $stats = [
            'mitra' => Mitra::query()->publik()->count(),
            'berjalan' => (clone $base)->where('status', KerjasamaModel::STATUS_BERJALAN)->count(),
            'selesai' => (clone $base)->where('status', KerjasamaModel::STATUS_SELESAI)->count(),
            'luaran' => LuaranKerjasama::query()->whereHas('kerjasama', fn ($query) => $query->publik())->count(),
        ];

        $kerjasamas = (clone $base)
            ->with(['mitra', 'tahapans', 'luarans'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($jenis, fn ($query) => $query->where('jenis', $jenis))
            ->when($bidang, fn ($query) => $query->where('bidang', $bidang))
            ->when($cari !== '', fn ($query) => $query->where(function ($query) use ($cari): void {
                $query->where('judul', 'like', '%'.$cari.'%')
                    ->orWhere('ringkasan', 'like', '%'.$cari.'%')
                    ->orWhere('bidang', 'like', '%'.$cari.'%')
                    ->orWhereHas('mitra', fn ($mitra) => $mitra->where('nama', 'like', '%'.$cari.'%'));
            }))
            ->orderByDesc('tanggal_mulai')->orderByDesc('id')
            ->get();

        return view('Kerjasama.project', [
            'section' => $definition,
            'kerjasamas' => $kerjasamas,
            'stats' => $stats,
            'status' => $status,
            'statusOptions' => [
                ['value' => KerjasamaModel::STATUS_BERJALAN, 'label' => 'Berjalan'],
                ['value' => KerjasamaModel::STATUS_SELESAI, 'label' => 'Selesai'],
            ],
            'jenis' => $jenis,
            'jenisOptions' => collect(KerjasamaModel::JENIS)
                ->map(fn (string $label, string $value): array => ['value' => $value, 'label' => $label])
                ->values()->all(),
            'bidang' => $bidang,
            'bidangOptions' => collect($bidangOptions)
                ->map(fn (string $item): array => ['value' => $item, 'label' => $item])
                ->values()->all(),
            'meta' => $this->meta($definition['label'], $definition['summary']),
        ]);
    }

    public function projectDetail(string $slug): View
    {
        $definition = Navigation::find('project') ?? abort(404, 'Seksi tidak ditemukan.');
        $kerjasama = KerjasamaModel::query()->publik()
            ->where('slug', $slug)
            ->with(['mitra', 'tahapans', 'luarans'])
            ->firstOrFail();

        return view('Kerjasama.project-detail', [
            'section' => $definition,
            'kerjasama' => $kerjasama,
            'meta' => $this->meta($kerjasama->judul.' | Project', $kerjasama->ringkasan ?: $definition['summary']),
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
