@extends('Guest.Layout.portal')
@php
    use App\Content\Kerjasama;
    $meta = ['title' => $ref['title'], 'description' => $ref['description']];
@endphp
@section('konten')
<div class="home-shell ks-home">
    <section class="home-hero ks-partnership-hero">
        <div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 home-hero-layout">
            <div>
                <p class="hero-label"><span></span>Mitra Strategis &amp; Kolaborasi Industri</p>
                <h1>Menghubungkan Keahlian<br class="ks-hero-break"> Kampus dengan Tantangan Nyata</h1>
                <p class="hero-description">Biro Bisnis dan Kerja Sama Politeknik Artificial Intelligence Budi Mulia Dua (PLAI BMD) mempertemukan keahlian kampus, riset terapan, dan kebutuhan mitra untuk membangun kolaborasi yang memberi manfaat nyata.</p>
                <div class="hero-actions"><a href="{{ route('alur.pengajuan') }}#helpdesk" class="biro-button biro-button-navy"><x-portal.icon name="heart-handshake" /> Jajaki Kolaborasi</a><a href="#helpdesk" class="biro-button biro-button-outline"><x-portal.icon name="messages" /> Diskusikan Kemitraan</a></div>
                <div class="hero-stats"><div><strong>75+</strong><span>Mitra Industri Aktif</span></div><div><strong>12</strong><span>Lab Komputasi &amp; Terapan</span></div><div><strong>100%</strong><span>Vokasi Berbasis Proyek Riil</span></div></div>
            </div>
            <div>
                <figure class="ks-hero-photo"><div class="ks-reference-photo"><img src="{{ asset('assets/images/kerjasama-reference.png') }}" width="1296" height="7134" alt="Ruang kolaborasi dan riset terapan PLAI BMD" fetchpriority="high"></div><figcaption><span class="biro-eyebrow">Fasilitas Riset Terapan</span><strong>Ruang Kolaborasi &amp; Komputasi Kinerja Tinggi PLAI BMD</strong></figcaption></figure>
                <div class="ks-grid ks-benefits">@foreach ([['brain', 'Keahlian AI Terapan', 'Pengembangan model, pengolahan data, dan penerapan AI sesuai kebutuhan organisasi.'], ['flask', 'Lab Riset Industri', 'Pengujian prototipe dan eksperimen komputasi bersama tim kampus.'], ['briefcase', 'Magang Berkelanjutan', 'Penempatan mahasiswa pada proyek nyata dengan pendampingan industri.'], ['bulb', 'Konsultasi Transformasi', 'Diskusi kesiapan adopsi AI dan pemanfaatan data untuk pengambilan keputusan.']] as $benefit)<div><x-portal.icon :name="$benefit[0]" /><h2>{{ $benefit[1] }}</h2><p>{{ $benefit[2] }}</p></div>@endforeach</div>
            </div>
        </div>
    </section>
    <section class="home-quote"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.icon name="quote" /><blockquote>“Kolaborasi kami tidak sebatas nota kesepahaman di atas kertas, melainkan komitmen menghasilkan solusi nyata yang berdaya guna dan bernilai tambah bagi kemajuan industri dan masyarakat.”</blockquote><p>Biro Bisnis &amp; Kerja Sama PLAI BMD</p></div></section>
    <section class="home-section" id="alur"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
        <x-portal.section-heading label="Mekanisme kerja sama" title="Alur Kemitraan Terstruktur & Cepat" description="Lima tahap untuk menyelaraskan kebutuhan, ruang lingkup, dan pelaksanaan kolaborasi." align="center" /><div class="ks-section-gap">@include('Kerjasama.parts.flow')</div><a href="{{ route('alur.persyaratan') }}" class="section-bottom-link">Lihat persyaratan dan persiapan calon mitra <x-portal.icon name="arrow-right" /></a>
    </div></section>
    <section class="home-section home-muted" id="project"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.section-heading label="Implementasi & luaran" title="Project Kerja Sama" description="Tahapan pelaksanaan dan luaran kerja sama yang sudah dipublikasikan." /><div class="ks-section-gap">@include('Kerjasama.parts.projects', ['projectLimit' => 3])</div><a href="{{ route('project.index') }}" class="section-bottom-link">Lihat semua project <x-portal.icon name="arrow-right" /></a></div></section>
    <section class="home-section" id="mitra"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.section-heading label="Mitra kerja sama" title="Mitra Kerja Sama PLAI BMD" description="Mitra yang telah memiliki kerja sama resmi dan disetujui untuk dipublikasikan." align="center" />@if (count(Kerjasama::partnerLogos()))<x-portal.partner-logos :partners="Kerjasama::partnerLogos()" />@else<x-portal.empty-state title="Mitra kerja sama belum dipublikasikan" message="Direktori akan diperbarui setelah data mitra dan kerja sama diverifikasi pengelola." icon="building-community" />@endif<a href="{{ route('mitra.index') }}" class="section-bottom-link">Lihat direktori mitra <x-portal.icon name="arrow-right" /></a></div></section>
    <section class="home-section home-muted"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-grid ks-grid-two">
        <div><x-portal.section-heading label="Agenda kemitraan" title="Program Terbuka Periode Ini" /><div class="ks-section-gap">@include('Kerjasama.parts.publications', ['publicationType' => 'agenda', 'publicationLimit' => 2])</div><a href="{{ route('informasi.agenda') }}" class="section-bottom-link">Lihat semua agenda <x-portal.icon name="arrow-right" /></a></div>
        <div><x-portal.section-heading label="Tanya jawab" title="Pertanyaan Umum Kemitraan (FAQ)" /><div class="ks-section-gap"><x-portal.faq-item :items="array_slice(Kerjasama::faq(true), 0, 4)" id-prefix="home-kemitraan" :open-first="false" /></div><a href="{{ route('informasi.faq') }}" class="section-bottom-link">Lihat semua pertanyaan <x-portal.icon name="arrow-right" /></a></div>
    </div></section>
    @include('Kerjasama.parts.inquiry')
</div>
@endsection
