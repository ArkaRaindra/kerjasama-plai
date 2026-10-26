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
                <p class="hero-description">Biro Bisnis dan Kerja Sama Politeknik Artificial Intelligence Budi Mulia Dua (PLAI BMD) memfasilitasi sinergi strategis antara talenta akademis, laboratorium riset kecerdasan buatan, dan mitra industri nasional serta global.</p>
                <div class="hero-actions"><a href="{{ route('alur.pengajuan') }}#helpdesk" class="biro-button biro-button-navy"><x-portal.icon name="heart-handshake" /> Jajaki Kolaborasi</a><a href="#helpdesk" class="biro-button biro-button-outline"><x-portal.icon name="messages" /> Diskusikan Kemitraan</a></div>
                <div class="hero-stats"><div><strong>75+</strong><span>Mitra Industri Aktif</span></div><div><strong>12</strong><span>Lab Komputasi &amp; Terapan</span></div><div><strong>100%</strong><span>Vokasi Berbasis Proyek Riil</span></div></div>
            </div>
            <div>
                <figure class="ks-hero-photo"><div class="ks-reference-photo"><img src="{{ asset('assets/images/kerjasama-reference.png') }}" width="1296" height="7134" alt="Ruang kolaborasi dan riset kecerdasan buatan" fetchpriority="high"></div><figcaption><span class="biro-eyebrow">Fasilitas Riset Unggulan</span><strong>Pusat Kecerdasan Buatan Terapan &amp; Komputasi Kinerja Tinggi PLAI BMD</strong></figcaption></figure>
                <div class="ks-grid ks-benefits">@foreach ([['brain', 'Keahlian AI Terapan', 'Model dan kurikulum AI, Python dan analisis data di perusahaan.'], ['flask', 'Lab Riset Industri', 'Kolaborasi HPC berorientasi untuk pengujian prototipe industri.'], ['briefcase', 'Magang Berkelanjutan', 'Talenta vokasi siap pakai berstandar kebutuhan industri.'], ['bulb', 'Konsultasi Transformasi', 'Kesiapan adopsi & konsultasi solusi terapan AI & BI.']] as $benefit)<div><x-portal.icon :name="$benefit[0]" /><h2>{{ $benefit[1] }}</h2><p>{{ $benefit[2] }}</p></div>@endforeach</div>
            </div>
        </div>
    </section>
    <section class="home-quote"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.icon name="quote" /><blockquote>“Kolaborasi kami tidak sebatas nota kesepahaman di atas kertas, melainkan komitmen menghasilkan solusi nyata yang berdaya guna dan bernilai tambah bagi kemajuan industri dan masyarakat.”</blockquote><p>Biro Bisnis &amp; Kerja Sama PLAI BMD</p></div></section>
    <section class="home-section" id="profil"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
        <x-portal.section-heading label="Tata kelola & integritas" title="Profil Biro Bisnis & Kerja Sama" :description="Kerjasama::contact()['description']" align="center" />
        <div class="ks-grid ks-values ks-section-gap">@foreach (Kerjasama::values() as $value)<div><x-portal.icon :name="$value['icon']" /><h3>{{ $value['title'] }}</h3><p>{{ $value['text'] }}</p></div>@endforeach</div>
        <div class="ks-grid ks-grid-three ks-section-gap">@foreach (Kerjasama::mandates() as $index => $mandate)<x-portal.info-card :icon="$mandate['icon']" :title="$mandate['title']" :text="$mandate['text']" :eyebrow="'Mandat 0'.($index + 1)" tone="navy" />@endforeach</div>
        <div class="ks-profile-links"><a href="{{ route('profil.index') }}" class="section-bottom-link">Kenali profil dan tata kelola biro <x-portal.icon name="arrow-right" /></a><a href="{{ route('profil.visi-misi') }}" class="section-bottom-link">Visi &amp; Misi <x-portal.icon name="arrow-right" /></a><a href="{{ route('profil.struktur-organisasi') }}" class="section-bottom-link">Struktur Organisasi <x-portal.icon name="arrow-right" /></a><a href="{{ route('profil.pejabat-staf') }}" class="section-bottom-link">Pejabat &amp; Staf <x-portal.icon name="arrow-right" /></a></div>
    </div></section>
    <section class="home-section home-muted" id="pilar"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
        <x-portal.section-heading label="Ruang kerja sama" title="Pilar Kolaborasi Terpadu PLAI BMD" description="Pilih bentuk kerja sama institusi: pendidikan, magang, riset bersama, pengembangan inovasi, pelatihan, atau forum industri." align="center" />
        <div class="ks-grid ks-grid-three ks-section-gap">@foreach (Kerjasama::pillars() as $index => $pillar)<x-portal.info-card :icon="$pillar['icon']" :title="$pillar['label']" :text="$pillar['summary']" :url="route('pilar.'.$pillar['slug'])" link-label="Lihat bentuk kerja sama" :tone="['navy', 'gold', 'red'][$index % 3]" />@endforeach</div>
    </div></section>
    <section class="home-section" id="layanan"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-business-layout">
        <div><x-portal.section-heading label="Layanan komersial & keahlian" title="Solusi Berbasis Kapabilitas Laboratorium" description="Ajukan kebutuhan teknis tertentu, seperti asesmen AI, analisis data, audit, atau pengujian. Tim menyusun lingkup layanan dan penawaran sesuai kebutuhan Anda." /><div class="ks-note"><h3>Mengapa Memilih Layanan PLAI?</h3><p>Pembahasan kebutuhan secara bertahap, pendekatan riset terapan, dan ruang pengembangan bersama.</p><a class="section-bottom-link" href="{{ route('layanan.index') }}">Lihat seluruh layanan <x-portal.icon name="arrow-right" /></a></div></div>
        <div class="ks-grid ks-grid-two">@foreach (array_slice(Kerjasama::services(), 0, 4) as $service)<x-portal.info-card :icon="$service['icon']" :title="$service['label']" :text="$service['summary']" :url="route('layanan.'.$service['slug'])" link-label="Detail layanan" tone="navy" />@endforeach<div class="ks-wide"><x-portal.info-card icon="rocket" title="Inkubasi Startup Teknologi Mahasiswa" text="Penjajakan ide usaha, validasi kebutuhan pengguna, dan pendampingan model bisnis." :url="route('layanan.inkubasi-startup')" link-label="Peluang inovasi" /></div></div>
    </div></section>
    <section class="home-section home-muted" id="alur"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
        <x-portal.section-heading label="Mekanisme kerja sama" title="Alur Kemitraan Terstruktur & Cepat" description="Lima tahap untuk menyelaraskan kebutuhan, ruang lingkup, dan pelaksanaan kolaborasi." align="center" /><div class="ks-section-gap">@include('Kerjasama.parts.flow')</div><a href="{{ route('alur.persyaratan') }}" class="section-bottom-link">Lihat persyaratan dan persiapan calon mitra <x-portal.icon name="arrow-right" /></a>
    </div></section>
    <section class="home-section" id="proyek"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.section-heading label="Studi kasus & hasil nyata" title="Dampak Terukur Kolaborasi" description="Penerapan kecerdasan buatan terapan pada tantangan riil mitra industri dan instansi di berbagai sektor strategis." /><div class="ks-section-gap">@include('Kerjasama.parts.projects')</div><a href="{{ route('proyek.studi-kasus') }}" class="section-bottom-link">Jelajahi studi kasus <x-portal.icon name="arrow-right" /></a></div></section>
    <section class="home-section home-muted" id="mitra"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12"><x-portal.section-heading label="Jejaring kemitraan" title="Jaringan Kolaborasi Terverifikasi" description="Membangun sinergi kampus, industri, dan pemerintah melalui kemitraan yang berkelanjutan." align="center" /><x-portal.partner-logos :partners="Kerjasama::partnerLogos()" /><a href="{{ route('proyek.mitra') }}" class="section-bottom-link">Lihat direktori mitra <x-portal.icon name="arrow-right" /></a></div></section>
    <section class="home-section"><div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-grid ks-grid-two">
        <div><x-portal.section-heading label="Agenda kemitraan" title="Program Terbuka Periode Ini" /><div class="ks-section-gap">@include('Kerjasama.parts.publications', ['publicationType' => 'agenda', 'publicationLimit' => 2])</div><a href="{{ route('informasi.agenda') }}" class="section-bottom-link">Lihat semua agenda <x-portal.icon name="arrow-right" /></a><h3 class="ks-subheading">Pusat Unduhan Dokumen Resmi</h3><div class="ks-downloads">@foreach (array_slice(Kerjasama::documents(), 0, 3) as $document)<div><x-portal.icon name="file-description" /><span>{{ $document['title'] }}</span>@if ($document['url'])<a href="{{ $document['url'] }}" target="_blank" rel="noopener noreferrer">Unduh {{ $document['format'] }}</a>@else<small>Belum tersedia</small>@endif</div>@endforeach</div><a href="{{ route('dokumen.index') }}" class="section-bottom-link">Semua dokumen <x-portal.icon name="arrow-right" /></a></div>
        <div><x-portal.section-heading label="Tanya jawab" title="Pertanyaan Umum Kemitraan (FAQ)" /><div class="ks-section-gap"><x-portal.faq-item :items="array_slice(Kerjasama::faq(true), 0, 4)" id-prefix="home-kemitraan" :open-first="false" /></div><a href="{{ route('informasi.faq') }}" class="section-bottom-link">Lihat semua pertanyaan <x-portal.icon name="arrow-right" /></a></div>
    </div></section>
    @include('Kerjasama.parts.inquiry')
</div>
@endsection
