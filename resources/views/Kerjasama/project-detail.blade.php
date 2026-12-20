@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Project', 'url' => route('project.index')], ['label' => $kerjasama->judul]]" />
<x-portal.page-hero :label="'Project · '.$kerjasama->jenisLabel()" :title="$kerjasama->judul"
    :description="$kerjasama->ringkasan" icon="briefcase" />

<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    <div class="helpdesk-card">
        <dl class="ks-contact-details">
            @if ($kerjasama->mitra)
                <div><dt>Mitra</dt><dd><a href="{{ route('mitra.detail', $kerjasama->mitra->slug) }}" class="underline">{{ $kerjasama->mitra->nama }}</a></dd></div>
                @if ($kerjasama->mitra->kategori)<div><dt>Kategori mitra</dt><dd>{{ $kerjasama->mitra->kategori }}</dd></div>@endif
            @endif
            <div><dt>Jenis dokumen</dt><dd>{{ $kerjasama->jenisLabel() }}</dd></div>
            @if ($kerjasama->dokumenPerjanjianLabel())<div><dt>Dokumen perjanjian</dt><dd>{{ $kerjasama->dokumenPerjanjianLabel() }}</dd></div>@endif
            <div><dt>Status</dt><dd>{{ $kerjasama->statusLabel() }}</dd></div>
            @if ($kerjasama->bidang)<div><dt>Bidang riset</dt><dd>{{ $kerjasama->bidang }}</dd></div>@endif
            @if ($kerjasama->periodeLabel())<div><dt>Masa berlaku</dt><dd>{{ $kerjasama->periodeLabel() }}</dd></div>@endif
            @if ($kerjasama->durasiLabel())<div><dt>Durasi kerja sama</dt><dd>{{ $kerjasama->durasiLabel() }}</dd></div>@endif
            @if ($kerjasama->lokasi)<div><dt>Lokasi</dt><dd>{{ $kerjasama->lokasi }}</dd></div>@endif
        </dl>
    </div>
    @if ($kerjasama->deskripsi)
        <div class="ks-section-gap">
            <x-portal.prose :paragraphs="preg_split('/\R\s*\R/', trim($kerjasama->deskripsi))" />
        </div>
    @endif
    <div class="helpdesk-card ks-section-gap">
        <x-portal.section-heading title="Perkembangan Hasil" size="compact" />
        <p class="mt-3"><span class="inline-flex rounded-full bg-[#F1F5F9] px-3 py-1 text-[12px] font-semibold text-[#003049] dark:bg-[#0B2233] dark:text-[#CEE5FF]">{{ $kerjasama->statusProdukLabel() }}</span></p>
        @if ($kerjasama->perkembangan)
            <p class="ks-lead mt-3">{{ $kerjasama->perkembangan }}</p>
        @endif
    </div>
</div></section>

<section class="home-section home-muted"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-grid ks-grid-two">
    <div>
        <x-portal.section-heading title="Tahapan Kerja Sama" size="compact" />
        <div class="ks-section-gap">
            @if ($kerjasama->tahapans->isNotEmpty())
                <x-portal.timeline :items="$kerjasama->tahapans->map(fn ($tahapan) => [
                    'period' => $tahapan->tanggal?->locale('id')->translatedFormat('j F Y'),
                    'title' => $tahapan->judul,
                    'text' => $tahapan->deskripsi,
                ])->all()" />
            @else
                <x-portal.empty-state title="Tahapan belum dipublikasikan" icon="list-check" />
            @endif
        </div>
    </div>
    <div>
        <x-portal.section-heading title="Luaran Kerja Sama" size="compact" />
        <div class="ks-section-gap flex flex-col gap-4">
            @forelse ($kerjasama->luarans as $luaran)
                <article class="helpdesk-card">
                    <p class="biro-eyebrow">{{ trim(($luaran->jenis ?? '').' · '.($luaran->tanggal?->locale('id')->translatedFormat('j F Y') ?? ''), ' ·') }}</p>
                    <h3 class="mt-2 text-[17px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $luaran->judul }}</h3>
                    @if ($luaran->deskripsi)<p class="ks-lead mt-2">{{ $luaran->deskripsi }}</p>@endif
                    <div class="flex flex-wrap gap-4 text-[13px] font-semibold">
                        @if ($luaran->url)<a href="{{ $luaran->url }}" target="_blank" rel="noopener noreferrer" class="underline">Buka luaran</a>@endif
                        @if ($luaran->dokumentasi_url)<a href="{{ $luaran->dokumentasi_url }}" target="_blank" rel="noopener noreferrer" class="underline">Lihat dokumentasi</a>@endif
                    </div>
                </article>
            @empty
                <x-portal.empty-state title="Luaran belum dipublikasikan" icon="file-description" />
            @endforelse
        </div>
    </div>
</div></section>
@include('Kerjasama.parts.cta')
@endsection
