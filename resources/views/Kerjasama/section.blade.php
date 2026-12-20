@extends('Guest.Layout.portal')
@section('konten')
<x-portal.breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => $section['label']]]" />
<x-portal.page-hero :label="'Biro Bisnis dan Kerja Sama'" :title="$section['label']" :description="$section['summary']" icon="heart-handshake" />
<x-portal.section-nav :section="$section['key']" :current="$section['key'].'.index'" />
<section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
    @if (count($section['children']))
        <div class="ks-grid ks-grid-three">
            @foreach ($section['children'] as $child)
                <x-portal.info-card :icon="$child['icon'] ?? 'arrow-up-right'" :title="$child['label']" :text="$child['summary']" :url="route($section['key'].'.'.$child['slug'])" link-label="Lihat selengkapnya" tone="navy" />
            @endforeach
        </div>
    @endif
    @if ($section['key'] === 'alur')
        <div class="ks-section-gap">@include('Kerjasama.parts.flow')</div>
        <div class="helpdesk-card ks-section-gap">
            <x-portal.section-heading title="Kontak Alur Kolaborasi" description="Sampaikan kebutuhan kolaborasi melalui formulir atau hubungi kanal email resmi berikut." size="compact" />
            @php $contact = \App\Content\Kerjasama::contact(); @endphp
            <dl class="ks-contact-details">
                <div>
                    <dt><x-portal.icon name="mail" />Email Biro Kerja Sama</dt>
                    <dd>@if ($contact['email'])<a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>@if ($contact['example']) <span class="text-[12px] opacity-70">(contoh)</span>@endif @else Belum dipublikasikan. @endif</dd>
                </div>
                <div>
                    <dt><x-portal.icon name="mail" />Email Humas</dt>
                    <dd>@if ($contact['email_humas'])<a href="mailto:{{ $contact['email_humas'] }}">{{ $contact['email_humas'] }}</a> @else Belum dipublikasikan. @endif</dd>
                </div>
            </dl>
        </div>
    @endif
</div></section>
@include('Kerjasama.parts.cta')
@endsection
