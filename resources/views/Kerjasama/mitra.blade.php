@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Mitra Kerja Sama']]" />
<x-portal.page-hero label="Mitra Kerja Sama" :title="$section['label']" :description="$section['summary']" icon="building-community" />

<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    <x-portal.section-heading label="Peta sebaran" title="Sebaran Mitra Kerja Sama" description="Titik peta menampilkan mitra yang telah memiliki koordinat dan kerja sama resmi." />
    <div class="ks-section-gap">
        <div id="mitra-map" class="ks-mitra-map" role="region" aria-label="Peta sebaran mitra kerja sama"></div>
        <script type="application/json" id="mitra-map-data">@json($markers)</script>
        <p class="ks-map-note">Peta dibundel bersama aset situs melalui npm/Vite tanpa memuat pustaka dari CDN. Ubin peta dimuat dari penyedia peta saat perangkat online; bila offline, area peta tetap tersedia dan daftar mitra di bawah dapat dibaca seperti biasa.</p>
        @if ($tanpaKoordinat > 0)
            <p class="ks-map-note">{{ $tanpaKoordinat }} mitra belum mencantumkan koordinat, sehingga hanya ditampilkan pada daftar di bawah.</p>
        @endif
    </div>
</div></section>

<section class="home-section home-muted"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    <x-portal.filter-bar :options="$kategoriOptions" :current="$kategori" :base-url="route('mitra.index')"
        query-key="kategori" label="Kategori mitra" />
    <p class="mt-4 text-[13px] text-[#475569] dark:text-[#94A3B8]">{{ $totalMitra }} mitra dengan kerja sama resmi ditampilkan.</p>

    @if ($mitras->isEmpty())
        <div class="ks-section-gap">
            <x-portal.empty-state title="Belum ada mitra yang cocok"
                message="Direktori hanya menampilkan mitra dengan kerja sama resmi yang telah terbit. Ubah saringan atau kembali lagi nanti."
                icon="building-community" />
        </div>
    @else
        <div class="ks-grid ks-grid-three ks-section-gap">
            @foreach ($mitras as $mitra)
                <x-portal.info-card icon="building-community" :title="$mitra->nama"
                    :text="$mitra->deskripsi"
                    :eyebrow="trim(($mitra->kategori ?? '').' · '.($mitra->wilayah ?? ''), ' ·')"
                    :footer="trim($mitra->kerjasamas->count().' kerja sama terpublikasi · '.($mitra->periodeKerjaSamaLabel() ?? '').' · '.($mitra->durasiKerjaSamaLabel() ? 'Durasi '.$mitra->durasiKerjaSamaLabel() : ''), ' ·')"
                    :url="route('mitra.detail', $mitra->slug)" link-label="Lihat profil mitra" tone="navy" />
            @endforeach
        </div>
    @endif
</div></section>
@include('Kerjasama.parts.cta')
@endsection
