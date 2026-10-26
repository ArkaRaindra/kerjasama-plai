@php
    use App\Content\Navigation;

    $year = date('Y');
    $contact = \App\Content\Kerjasama::contact();

    $footerGroups = [
        ['Kolaborasi', ['pilar.riset-terapan', 'pilar.magang-studi-independen', 'layanan.index', 'proyek.mitra']],
        ['Kemitraan', ['alur.prosedur', 'alur.persyaratan', 'alur.legalitas-hki', 'dokumen.index']],
    ];
@endphp

<footer class="border-t-4 border-[#ECA328] bg-[#003049] pt-16">
    <div class="mx-auto grid w-full max-w-[1184px] grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-4 lg:gap-8 lg:px-12">
        <div>
            <div class="flex items-center gap-3">
                <img src="{{ $contact['logo'] }}" alt="Logo Politeknik Artificial Intelligence Budi Mulia Dua" class="h-18 w-auto">
            </div>
            <p class="mt-4 text-[14px] leading-[22.75px] text-white/75">
                {{ $contact['description'] }}</p>
        </div>

        @foreach ($footerGroups as $group)
            <div>
                <h2 class="pb-1 text-[14px] font-bold uppercase leading-5 tracking-[0.05em] text-[#ECA328]">{{ $group[0] }}</h2>
                <ul class="flex flex-col gap-2 pt-1">
                    @foreach ($group[1] as $routeName)
                        <li>
                            <a href="{{ Navigation::hrefFor($routeName) }}"
                                @if (Navigation::isExternalRoute($routeName)) target="_blank" rel="noopener noreferrer" @endif
                                class="text-[14px] leading-[18px] text-white/75 transition-colors hover:text-white">
                                {{ Navigation::label($routeName) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div>
            <h2 class="pb-1 text-[14px] font-bold uppercase leading-5 tracking-[0.05em] text-[#ECA328]">Kontak</h2>
            <ul class="flex flex-col gap-2 pt-1">
                <li class="flex items-start gap-2">
                    <x-portal.icon name="map-pin" class="mt-0.5 shrink-0 text-[16px] text-[#ECA328]" />
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=Politeknik+Artificial+Intelligence+Budi+Mulia+Dua" target="_blank" rel="noopener"
                        class="text-[14px] leading-[18px] text-white/75 transition-colors hover:text-white">{{ $contact['address'] }}</a>
                </li>
                @if ($contact['phone'])
                <li class="flex items-start gap-2">
                    <x-portal.icon name="phone" class="mt-0.5 shrink-0 text-[16px] text-[#ECA328]" />
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contact['phone']) }}" class="text-[14px] leading-[18px] text-white/75 transition-colors hover:text-white">{{ $contact['phone'] }}</a>
                </li>
                @endif
                @if ($contact['email'])
                <li class="flex items-start gap-2">
                    <x-portal.icon name="mail" class="mt-0.5 shrink-0 text-[16px] text-[#ECA328]" />
                    <a href="mailto:{{ $contact['email'] }}"
                        class="text-[14px] leading-[18px] text-white/75 transition-colors hover:text-white">{{ $contact['email'] }}</a>
                    @if ($contact['example'])<span class="text-[12px] text-white/60">(contoh)</span>@endif
                </li>
                @endif
                <li class="flex items-start gap-2">
                    <x-portal.icon name="clock" class="mt-0.5 shrink-0 text-[16px] text-[#ECA328]" />
                    <span class="text-[14px] leading-[18px] text-white/75">{{ $contact['days'] }}, {{ $contact['hours'] }}</span>
                </li>
            </ul>
            <p class="mt-4 text-[14px] leading-[18px] text-white/60">Pertanyaan layanan dicatat melalui formulir informasi atau halaman <a href="{{ route('informasi.bantuan') }}"
                    class="underline hover:text-white">bantuan</a>.</p>
        </div>
    </div>

    <div class="mt-10 border-t border-white/10 bg-[#00283C] py-4">
        <div
            class="mx-auto flex w-full max-w-[1184px] flex-col items-center justify-between gap-2 px-4 text-[14px] leading-[18px] text-white/70 sm:flex-row sm:px-6 lg:px-12">
            <p>&copy; {{ $year }} Biro Bisnis dan Kerja Sama PLAI BMD.</p>
            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-2">
                <a href="{{ route('profil.kontak') }}" class="transition-colors hover:text-white">Kontak</a>
                <span class="text-white/30">/</span>
                <a href="{{ route('informasi.faq') }}" class="transition-colors hover:text-white">FAQ</a>
                <span class="text-white/30">/</span>
                <a href="{{ route('dokumen.index') }}" class="transition-colors hover:text-white">Dokumen</a>
            </div>
        </div>
    </div>
</footer>
