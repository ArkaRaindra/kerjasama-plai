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
@if (in_array($section['key'].'.'.$page['slug'], ['alur.pengajuan', 'informasi.bantuan'], true))
    @include('Kerjasama.parts.inquiry')
@else
    @include('Kerjasama.parts.cta')
@endif
@endsection
