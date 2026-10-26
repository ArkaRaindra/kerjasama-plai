@php
    $publications = \App\Content\KerjasamaCms::publications($publicationType);
    if (isset($publicationLimit)) {
        $publications = array_slice($publications, 0, $publicationLimit);
    }
@endphp
@if (count($publications))
    <div class="ks-grid">
        @foreach ($publications as $publication)
            <x-portal.article-card :title="$publication['title']" :excerpt="$publication['excerpt']"
                :category="$publication['category']" :date="$publication['date']"
                :url="route('informasi.berita.show', $publication['slug'])" />
            @if ($publicationType === 'agenda')
                <dl class="ks-lead">
                    <dt>Waktu kegiatan</dt><dd>{{ $publication['start'] }} – {{ $publication['end'] }}</dd>
                    @if ($publication['participants'])<dt>Peserta</dt><dd>{{ $publication['participants'] }}</dd>@endif
                    @if ($publication['coordinator'])<dt>Koordinator</dt><dd>{{ $publication['coordinator'] }}</dd>@endif
                </dl>
            @endif
        @endforeach
    </div>
@else
    <x-portal.empty-state :title="$publicationType === 'agenda' ? 'Agenda akan segera dipublikasikan' : 'Belum ada berita atau pengumuman kemitraan yang dipublikasikan.'"
        message="Informasi kegiatan akan ditampilkan setelah diterbitkan oleh biro." icon="calendar-event" />
@endif
