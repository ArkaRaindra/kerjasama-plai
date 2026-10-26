@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => $section['label'], 'url' => route($section['key'].'.index')], ['label' => $page['label']]]" />
<x-portal.page-hero :label="$section['label']" :title="$content['hero']['title']" :description="$content['summary']" :icon="$content['hero']['icon']" />
<x-portal.section-nav :section="$section['key']" :current="$section['key'].'.'.$page['slug']" />
@if (! empty($content['intro']))
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.prose :paragraphs="[$content['intro']]" /></div></section>
@endif
@include('Portal.parts.blocks', ['content' => $content])
@if ($section['key'] === 'informasi' && in_array($page['slug'], ['agenda', 'pengumuman'], true))
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">@include('Kerjasama.parts.publications', ['publicationType' => $page['slug']])</div></section>
@endif
@if ($section['key'].'.'.$page['slug'] === 'proyek.mitra')
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.partner-logos :partners="\App\Content\Kerjasama::partnerLogos()" /></div></section>
@endif
@if ($section['key'] === 'dokumen')
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    @php
        $categories = ['panduan' => ['Panduan', 'Katalog'], 'formulir' => ['Formulir'], 'mou-pks' => ['Perjanjian']];
        $documents = array_values(array_filter(\App\Content\Kerjasama::documents(), fn ($document) => in_array($document['category'], $categories[$page['slug']], true)));
    @endphp
    <p class="ks-lead">Berkas akan dapat diunduh setelah tersedia dan disahkan oleh pengelola.</p>
    <x-portal.document-table :documents="$documents" />
</div></section>
@endif
@if (in_array($section['key'].'.'.$page['slug'], ['profil.kontak', 'alur.pengajuan', 'informasi.bantuan'], true))
    @include('Kerjasama.parts.inquiry')
@elseif ($section['key'].'.'.$page['slug'] === 'proyek.studi-kasus')
    <section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">@include('Kerjasama.parts.projects')</div></section>
    @include('Kerjasama.parts.cta')
@else
    @include('Kerjasama.parts.cta')
@endif
@endsection
