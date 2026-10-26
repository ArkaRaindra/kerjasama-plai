@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => $section['label']]]" />
<x-portal.page-hero :label="'Biro Bisnis dan Kerja Sama'" :title="$section['label']" :description="$section['summary']" icon="heart-handshake" />
<x-portal.section-nav :section="$section['key']" :current="$section['key'].'.index'" />
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    @if ($section['key'] === 'pilar')
        <p class="ks-lead">Pilar menjelaskan bentuk kemitraan antarorganisasi, misalnya program magang atau riset bersama. Jika kebutuhan Anda berupa pekerjaan teknis tertentu, lihat <a class="underline" href="{{ route('layanan.index') }}">Layanan Bisnis</a>.</p>
    @elseif ($section['key'] === 'layanan')
        <p class="ks-lead">Layanan menjelaskan solusi yang dapat diminta dengan ruang lingkup dan luaran tertentu, misalnya asesmen AI atau analisis data. Untuk membangun program bersama, lihat <a class="underline" href="{{ route('pilar.index') }}">Pilar Kolaborasi</a>.</p>
    @endif
    <div class="ks-grid ks-grid-three">
        @foreach ($section['children'] as $child)
            <x-portal.info-card :icon="$child['icon'] ?? 'arrow-up-right'" :title="$child['label']" :text="$child['summary']" :url="route($section['key'].'.'.$child['slug'])" link-label="Lihat selengkapnya" tone="navy" />
        @endforeach
    </div>
    @if ($section['key'] === 'alur')<div class="ks-section-gap">@include('Kerjasama.parts.flow')</div>@endif
    @if ($section['key'] === 'dokumen')<div class="ks-section-gap"><x-portal.document-table :documents="\App\Content\Kerjasama::documents()" /></div>@endif
    @if ($section['key'] === 'proyek')<div class="ks-section-gap">@include('Kerjasama.parts.projects')</div>@endif
</div></section>
@include('Kerjasama.parts.cta')
@endsection
