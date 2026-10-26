@extends('Guest.Layout.portal')

@section('konten')
    <x-portal.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => $section['label'], 'url' => route('informasi.index')],
        ['label' => 'Pengumuman Biro', 'url' => route('informasi.pengumuman')],
        ['label' => $article['title']],
    ]" />

    <x-portal.page-hero :label="($article['example'] ?? true) ? 'Pengumuman contoh' : 'Pengumuman Biro'" :title="$article['title']"
        :description="$article['excerpt'] ?? null" icon="news" />

    <section class="border-b border-[#E2E8F0] bg-white px-4 py-10 sm:px-6 lg:px-12 dark:border-[#1E3A52] dark:bg-[#001526]">
        <div class="mx-auto w-full max-w-[1280px]">
            @if ($article['example'] ?? true)
            <x-portal.alert-box title="Data contoh" tone="info" icon="info-circle">
                <p>Pengumuman, jadwal, dan nama petugas digunakan untuk pratinjau portal biro.</p>
            </x-portal.alert-box>
            @endif

            <dl class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-[#475569] dark:text-[#C2C7CC]">
                <div>
                    <dt class="inline font-semibold text-[#003049] dark:text-[#CEE5FF]">Tanggal: </dt>
                    <dd class="inline">{{ $article['date'] ?? 'Belum tersedia' }}</dd>
                </div>
                @if (! empty($article['author']))
                    <div>
                        <dt class="inline font-semibold text-[#003049] dark:text-[#CEE5FF]">Sumber: </dt>
                        <dd class="inline">{{ $article['author'] }}</dd>
                    </div>
                @endif
                @if (! empty($article['category']))
                    <div>
                        <dt class="inline font-semibold text-[#003049] dark:text-[#CEE5FF]">Kategori: </dt>
                        <dd class="inline">{{ $article['category'] }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-8 max-w-3xl">
                <x-portal.prose :paragraphs="$article['paragraphs'] ?? []" />
            </div>

            <a href="{{ route('informasi.pengumuman') }}"
                class="mt-10 inline-flex items-center gap-2 text-[14px] font-bold text-[#A82B1B] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ECA328] dark:text-[#FFBA40]">
                <x-portal.icon name="arrow-left" class="h-4 w-4" />
                Kembali ke pengumuman biro
            </a>
        </div>
    </section>

    @if (count($related) > 0)
        <section class="border-t border-[#E2E8F0] bg-[#F8FAFC] px-4 py-10 sm:px-6 lg:px-12 dark:border-[#1E3A52] dark:bg-[#000F1E]">
            <div class="mx-auto w-full max-w-[1280px]">
                <x-portal.section-heading label="Informasi lainnya" title="Pengumuman Biro Lainnya"
                    description="Informasi dan pembaruan layanan dari setiap bagian biro." />
                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    @foreach ($related as $item)
                        <x-portal.article-card :title="$item['title']" :excerpt="$item['excerpt'] ?? null"
                            :category="$item['category'] ?? null" :date="$item['date'] ?? null"
                            :url="route('informasi.berita.show', $item['slug'])" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
