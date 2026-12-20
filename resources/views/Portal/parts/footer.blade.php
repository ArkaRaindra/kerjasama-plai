@php
    use App\Content\Navigation;

    $year = date('Y');
    $contact = \App\Content\Kerjasama::contact();

    $footerGroups = [
        ['Kolaborasi', ['alur.pengajuan', 'project.index', 'mitra.index']],
        ['Informasi', ['informasi.agenda', 'informasi.pengumuman', 'informasi.faq', 'informasi.bantuan']],
    ];
@endphp

<footer class="border-t-4 border-[#ECA328] bg-white pt-16 dark:bg-[#003049]">
    <div class="mx-auto grid w-full max-w-[1184px] grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-4 lg:gap-8 lg:px-12">
        <div>
            <div class="flex items-center gap-3">
                <img src="{{ $contact['logo'] }}" alt="Logo Politeknik Artificial Intelligence Budi Mulia Dua" class="h-18 w-auto">
            </div>
            <p class="mt-4 text-[14px] leading-[22.75px] text-[#475569] dark:text-white/75">
                {{ $contact['description'] }}</p>
        </div>

        @foreach ($footerGroups as $group)
            <div>
                <h2 class="pb-1 text-[14px] font-bold uppercase leading-5 tracking-[0.05em] text-[#B45309] dark:text-[#ECA328]">{{ $group[0] }}</h2>
                <ul class="flex flex-col gap-2 pt-1">
                    @foreach ($group[1] as $routeName)
                        <li>
                            <a href="{{ Navigation::hrefFor($routeName) }}"
                                @if (Navigation::isExternalRoute($routeName)) target="_blank" rel="noopener noreferrer" @endif
                                class="text-[14px] leading-[18px] text-[#475569] transition-colors hover:text-[#A82B1B] dark:text-white/75 dark:hover:text-white">
                                {{ Navigation::label($routeName) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div>
            <h2 class="pb-1 text-[14px] font-bold uppercase leading-5 tracking-[0.05em] text-[#B45309] dark:text-[#ECA328]">Kontak</h2>
            <ul class="flex flex-col gap-2 pt-1">
                <li class="flex items-start gap-2">
                    <x-portal.icon name="map-pin" class="mt-0.5 shrink-0 text-[16px] text-[#B45309] dark:text-[#ECA328]" />
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=Politeknik+Artificial+Intelligence+Budi+Mulia+Dua" target="_blank" rel="noopener"
                        class="text-[14px] leading-[18px] text-[#475569] transition-colors hover:text-[#A82B1B] dark:text-white/75 dark:hover:text-white">{{ $contact['address'] }}</a>
                </li>
                @if ($contact['phone'])
                <li class="flex items-start gap-2">
                    <x-portal.icon name="phone" class="mt-0.5 shrink-0 text-[16px] text-[#B45309] dark:text-[#ECA328]" />
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contact['phone']) }}" class="text-[14px] leading-[18px] text-[#475569] transition-colors hover:text-[#A82B1B] dark:text-white/75 dark:hover:text-white">{{ $contact['phone'] }}</a>
                </li>
                @endif
                @if ($contact['email'])
                <li class="flex items-start gap-2">
                    <x-portal.icon name="mail" class="mt-0.5 shrink-0 text-[16px] text-[#B45309] dark:text-[#ECA328]" />
                    <a href="mailto:{{ $contact['email'] }}"
                        class="text-[14px] leading-[18px] text-[#475569] transition-colors hover:text-[#A82B1B] dark:text-white/75 dark:hover:text-white">{{ $contact['email'] }}</a>
                    @if ($contact['example'])<span class="text-[12px] text-[#94A3B8] dark:text-white/60">(contoh)</span>@endif
                </li>
                @endif
                <li class="flex items-start gap-2">
                    <x-portal.icon name="clock" class="mt-0.5 shrink-0 text-[16px] text-[#B45309] dark:text-[#ECA328]" />
                    <span class="text-[14px] leading-[18px] text-[#475569] dark:text-white/75">{{ $contact['days'] }}, {{ $contact['hours'] }}</span>
                </li>
            </ul>
            <p class="mt-4 text-[14px] leading-[18px] text-[#64748B] dark:text-white/60">Pertanyaan layanan dicatat melalui formulir informasi atau halaman <a href="{{ route('informasi.bantuan') }}"
                    class="underline hover:text-[#A82B1B] dark:hover:text-white">bantuan</a>.</p>
        </div>
    </div>

    <div class="mt-10 border-t border-[#E6EAEF] bg-[#F4F7FB] py-4 dark:border-white/10 dark:bg-[#00283C]">
        <div
            class="mx-auto flex w-full max-w-[1184px] flex-col items-center justify-between gap-2 px-4 text-[14px] leading-[18px] text-[#64748B] sm:flex-row sm:px-6 lg:px-12 dark:text-white/70">
            <p>&copy; {{ $year }} Biro Bisnis dan Kerja Sama PLAI BMD.</p>
            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-2">
                <a href="{{ route('alur.pengajuan') }}" class="transition-colors hover:text-[#A82B1B] dark:hover:text-white">Kontak</a>
                <span class="text-[#CBD5E1] dark:text-white/30">/</span>
                <a href="{{ route('informasi.faq') }}" class="transition-colors hover:text-[#A82B1B] dark:hover:text-white">FAQ</a>
                <span class="text-[#CBD5E1] dark:text-white/30">/</span>
                <a href="{{ route('informasi.bantuan') }}" class="transition-colors hover:text-[#A82B1B] dark:hover:text-white">Bantuan</a>
            </div>
        </div>
    </div>
</footer>
