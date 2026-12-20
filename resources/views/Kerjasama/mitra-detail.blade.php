@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Mitra Kerja Sama', 'url' => route('mitra.index')], ['label' => $mitra->nama]]" />
<x-portal.page-hero :label="trim(($mitra->kategori ?? 'Mitra Kerja Sama').' · '.($mitra->wilayah ?? ''), ' ·')" :title="$mitra->nama"
    :description="$mitra->deskripsi" icon="building-community" />

<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-grid ks-grid-two">
    <div class="helpdesk-card">
        <x-portal.section-heading title="Profil Mitra" size="compact" />
        @if ($mitra->logoUrl())
            <img src="{{ $mitra->logoUrl() }}" alt="Logo {{ $mitra->nama }}" class="mb-5 h-20 w-auto max-w-[220px] object-contain" loading="lazy">
        @endif
        @if ($mitra->deskripsi)
            <p class="ks-lead">{{ $mitra->deskripsi }}</p>
        @endif
        <dl class="ks-contact-details">
            @if ($mitra->kategori)<div><dt>Kategori</dt><dd>{{ $mitra->kategori }}</dd></div>@endif
            @if ($mitra->wilayah)<div><dt>Wilayah</dt><dd>{{ $mitra->wilayah }}</dd></div>@endif
            @if ($mitra->alamat)<div><dt><x-portal.icon name="map-pin" />Alamat</dt><dd>{{ $mitra->alamat }}</dd></div>@endif
            @if ($mitra->periodeKerjaSamaLabel())<div><dt>Masa kerja sama</dt><dd>{{ $mitra->periodeKerjaSamaLabel() }}</dd></div>@endif
            @if ($mitra->durasiKerjaSamaLabel())<div><dt>Durasi kerja sama</dt><dd>{{ $mitra->durasiKerjaSamaLabel() }}</dd></div>@endif
            @if ($mitra->website)<div><dt><x-portal.icon name="world" />Situs web</dt><dd><a href="{{ $mitra->website }}" target="_blank" rel="noopener noreferrer">{{ $mitra->website }}</a></dd></div>@endif
            @if ($mitra->email)<div><dt><x-portal.icon name="mail" />Email</dt><dd><a href="mailto:{{ $mitra->email }}">{{ $mitra->email }}</a></dd></div>@endif
            @if ($mitra->telepon)<div><dt><x-portal.icon name="phone" />Telepon</dt><dd><a href="tel:{{ preg_replace('/[^+0-9]/', '', $mitra->telepon) }}">{{ $mitra->telepon }}</a></dd></div>@endif
        </dl>
        <a href="{{ route('mitra.index') }}" class="section-bottom-link">Kembali ke direktori mitra <x-portal.icon name="arrow-right" /></a>
    </div>
    <div>
        <x-portal.section-heading title="Kerja Sama Resmi" description="Daftar kerja sama yang telah disetujui untuk publikasi." size="compact" />
        <div class="ks-section-gap flex flex-col gap-6">
            @forelse ($mitra->kerjasamas as $kerjasama)
                <article class="helpdesk-card">
                    <p class="biro-eyebrow">{{ $kerjasama->jenisLabel() }} · {{ $kerjasama->statusLabel() }}</p>
                    <h3 class="mt-2 text-[20px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">
                        <a href="{{ route('project.detail', $kerjasama->slug) }}" class="hover:underline">{{ $kerjasama->judul }}</a>
                    </h3>
                    <dl class="ks-contact-details mt-3">
                        <div><dt>Status</dt><dd>{{ $kerjasama->statusLabel() }}</dd></div>
                        <div><dt>Jenis dokumen</dt><dd>{{ $kerjasama->jenisLabel() }}</dd></div>
                        @if ($kerjasama->dokumenPerjanjianLabel())<div><dt>Dokumen perjanjian</dt><dd>{{ $kerjasama->dokumenPerjanjianLabel() }}</dd></div>@endif
                        @if ($kerjasama->bidang)<div><dt>Bidang riset</dt><dd>{{ $kerjasama->bidang }}</dd></div>@endif
                        @if ($kerjasama->periodeLabel())<div><dt>Masa berlaku</dt><dd>{{ $kerjasama->periodeLabel() }}</dd></div>@endif
                        @if ($kerjasama->durasiLabel())<div><dt>Durasi kerja sama</dt><dd>{{ $kerjasama->durasiLabel() }}</dd></div>@endif
                    </dl>
                    @if ($kerjasama->ringkasan)<p class="ks-lead mt-3">{{ $kerjasama->ringkasan }}</p>@endif
                    <p class="mt-3 text-[13px] text-[#475569] dark:text-[#94A3B8]"><span class="inline-flex rounded-full bg-[#F1F5F9] px-3 py-1 text-[12px] font-semibold text-[#003049] dark:bg-[#0B2233] dark:text-[#CEE5FF]">{{ $kerjasama->statusProdukLabel() }}</span></p>
                    @if ($kerjasama->perkembangan)<p class="mt-2 text-[13px] leading-relaxed text-[#475569] dark:text-[#C2C7CC]">{{ $kerjasama->perkembangan }}</p>@endif

                    @if ($kerjasama->tahapans->isNotEmpty())
                        <h4 class="ks-subheading">Tahapan</h4>
                        <x-portal.timeline :items="$kerjasama->tahapans->map(fn ($tahapan) => [
                            'period' => $tahapan->tanggal?->locale('id')->translatedFormat('j F Y'),
                            'title' => $tahapan->judul,
                            'text' => $tahapan->deskripsi,
                        ])->all()" />
                    @endif

                    @if ($kerjasama->luarans->isNotEmpty())
                        <h4 class="ks-subheading">Luaran</h4>
                        <ul class="flex flex-col gap-2">
                            @foreach ($kerjasama->luarans as $luaran)
                                <li class="rounded-xl border border-[#E2E8F0] px-4 py-3 text-[14px] dark:border-[#1E3A52]">
                                    <strong>{{ $luaran->judul }}</strong>
                                    @if ($luaran->jenis)<span class="text-[12px] text-[#64748B] dark:text-[#94A3B8]"> · {{ $luaran->jenis }}</span>@endif
                                    @if ($luaran->url)<a href="{{ $luaran->url }}" target="_blank" rel="noopener noreferrer" class="ml-1 underline">Buka luaran</a>@endif
                                    @if ($luaran->dokumentasi_url)<a href="{{ $luaran->dokumentasi_url }}" target="_blank" rel="noopener noreferrer" class="ml-1 underline">Dokumentasi</a>@endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('project.detail', $kerjasama->slug) }}" class="section-bottom-link">Lihat detail project <x-portal.icon name="arrow-right" /></a>
                </article>
            @empty
                <x-portal.empty-state title="Belum ada kerja sama terpublikasi" icon="briefcase" />
            @endforelse
        </div>
    </div>
</div></section>
@include('Kerjasama.parts.cta')
@endsection
