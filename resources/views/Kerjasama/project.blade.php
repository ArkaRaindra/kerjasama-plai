@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Project']]" />
<x-portal.page-hero label="Project" :title="$section['label']" :description="$section['summary']" icon="briefcase" />

<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    <div class="ks-grid ks-grid-four">
        <x-portal.statistic-card :value="$stats['mitra']" label="Mitra kerja sama" note="Dengan kerja sama resmi terpublikasi" icon="building-community" />
        <x-portal.statistic-card :value="$stats['berjalan']" label="Kerja sama berjalan" note="Sedang dilaksanakan" icon="progress" />
        <x-portal.statistic-card :value="$stats['selesai']" label="Kerja sama selesai" note="Telah selesai dan dipublikasikan" icon="circle-check" />
        <x-portal.statistic-card :value="$stats['luaran']" label="Luaran terpublikasi" note="Hasil yang tercatat pada project" icon="file-description" />
    </div>
</div></section>

<section class="home-section home-muted"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    <x-portal.filter-bar :filters="[
            ['options' => $statusOptions, 'current' => $status, 'queryKey' => 'status', 'label' => 'Status kerja sama'],
            ['options' => $jenisOptions, 'current' => $jenis, 'queryKey' => 'jenis', 'label' => 'Jenis dokumen'],
            ['options' => $bidangOptions, 'current' => $bidang, 'queryKey' => 'bidang', 'label' => 'Bidang riset'],
        ]" :base-url="route('project.index')" />
    <div class="ks-section-gap">
        @if ($kerjasamas->isEmpty())
            <x-portal.empty-state title="Belum ada project yang cocok"
                message="Project yang dipublikasikan hanya berisi kerja sama resmi yang telah diverifikasi pengelola."
                icon="briefcase" />
        @else
            <div class="ks-grid ks-grid-three">
                @foreach ($kerjasamas as $kerjasama)
                    <x-portal.info-card icon="briefcase" :title="$kerjasama->judul"
                        :text="$kerjasama->ringkasan"
                        :eyebrow="$kerjasama->jenisLabel().' · '.$kerjasama->statusLabel()"
                        :footer="trim(($kerjasama->mitra?->nama ?? '').' · '.($kerjasama->periodeLabel() ?? '').' · '.($kerjasama->durasiLabel() ? 'Durasi '.$kerjasama->durasiLabel() : ''), ' ·')"
                        :url="route('project.detail', $kerjasama->slug)" link-label="Lihat detail project" tone="navy" />
                @endforeach
            </div>
        @endif
    </div>
</div></section>
@include('Kerjasama.parts.cta')
@endsection
