@props(['title', 'text' => null, 'url' => null, 'meta' => null, 'kind' => 'artikel', 'image' => null])

@php
    $kindLabel = [
        'artikel' => 'Artikel',
        'infografis' => 'Infografis',
        'video' => 'Video',
        'modul' => 'Modul',
        'berita' => 'Berita',
    ][$kind] ?? ucfirst($kind);

    $tag = $url ? 'a' : 'article';
@endphp

<{{ $tag }} @if ($url) href="{{ $url }}" @endif
    class="group grid gap-4 overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white transition-colors hover:border-[#FCD34D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] sm:grid-cols-[140px_1fr] dark:border-[#1E3A52] dark:bg-[rgba(6,33,53,0.7)] dark:hover:bg-[rgba(6,33,53,0.9)]">
    <div class="relative min-h-[110px] overflow-hidden bg-[#0B2233] sm:min-h-full">
        <img src="{{ $image ?: asset('assets/narkoba/kampus.png') }}" alt=""
            class="h-full w-full object-cover opacity-70 transition-transform duration-500 group-hover:scale-105">
        <span class="absolute left-3 top-3 rounded-full bg-[#FFB630] px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-[#001E2E]">
            {{ $kindLabel }}
        </span>
    </div>
    <div class="flex flex-col justify-center px-4 py-4 sm:pr-5">
        <h3 class="text-[16px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $title }}</h3>
        @if ($text)
            <p class="mt-1.5 line-clamp-2 text-[13px] leading-5 text-[#475569] dark:text-[#C2C7CC]">{{ $text }}</p>
        @endif
        @if ($meta)
            <p class="mt-3 text-[12px] font-medium text-[#94A3B8]">{{ $meta }}</p>
        @endif
    </div>
</{{ $tag }}>
