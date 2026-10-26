@php
    use App\Content\Navigation;

    $current = request()->route()?->getName() ?? '';
@endphp

<div class="sticky top-0 z-50" data-biro-header>
    <div class="border-b border-[#E6EAEF] bg-[#F4F6F8] dark:border-[#1E3A52] dark:bg-[#001526]">
        <div
            class="mx-auto flex h-9 w-full max-w-[1200px] items-center justify-between gap-4 px-4 text-[11px] text-[#5C6B7A] sm:px-6 dark:text-[#94A3B8]">
            <p class="flex min-w-0 items-center gap-2 truncate">
                <span class="truncate font-semibold uppercase tracking-[0.04em] text-[#003049] dark:text-[#CEE5FF]">Biro Bisnis dan Kerja Sama</span>
                <span class="hidden text-[#C5CED6] lg:inline dark:text-[#1E3A52]">|</span>
                <span class="hidden truncate lg:inline">Politeknik Artificial Intelligence Budi Mulia Dua</span>
            </p>
            <div class="hidden shrink-0 items-center gap-4 sm:flex">
                <a href="https://plai.ac.id" target="_blank" rel="noopener"
                    class="hover:text-[#A82B1B] dark:hover:text-[#FFBA40]">Portal Utama plai.ac.id</a>
                <span class="text-[#C5CED6] dark:text-[#1E3A52]">|</span>
                @if (\App\Content\Kerjasama::contact()['email'])<a href="mailto:{{ \App\Content\Kerjasama::contact()['email'] }}" class="hover:text-[#A82B1B] dark:hover:text-[#FFBA40]">{{ \App\Content\Kerjasama::contact()['email'] }}</a>@else<a href="{{ route('profil.kontak') }}">Kontak Sekretariat</a>@endif
            </div>
        </div>
    </div>

    <header class="border-b border-[#EEF1F4] bg-white/95 backdrop-blur-md dark:border-[#1E3A52] dark:bg-[rgba(0,21,38,0.95)]">
        <div class="mx-auto flex h-[76px] w-full max-w-[1200px] items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="Biro Bisnis dan Kerja Sama - Beranda">
                <img src="{{ \App\Content\Kerjasama::contact()['logo'] }}" alt="Logo Politeknik Artificial Intelligence Budi Mulia Dua"
                    class="h-16 max-h-16 w-auto object-contain">
            </a>

            <nav class="hidden items-center gap-3 xl:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" @class([
                    'text-[13px] font-medium transition-colors',
                    'font-semibold text-[#A82B1B] dark:text-[#FFBA40]' => $current === 'home',
                    'text-[#3E5160] hover:text-[#A82B1B] dark:text-[#C2C7CC] dark:hover:text-[#FFBA40]' => $current !== 'home',
                ]) @if ($current === 'home') aria-current="page" @endif>Beranda</a>

                @foreach (Navigation::primary() as $item)
                    @php
                        $isActive = str_starts_with($current, $item['match']);
                        $sectionKey = rtrim($item['match'], '.');
                        $isActive = $isActive || ($sectionKey === 'dokumen' && str_starts_with($current, 'informasi.'));
                        $children = Navigation::children($sectionKey);
                        $lastGroup = null;
                    @endphp

                    @if (count($children) === 0)
                        <a href="{{ route($sectionKey . '.index') }}" @class([
                            'text-[13px] font-medium transition-colors',
                            'font-semibold text-[#A82B1B] dark:text-[#FFBA40]' => $isActive,
                            'text-[#3E5160] hover:text-[#A82B1B] dark:text-[#C2C7CC] dark:hover:text-[#FFBA40]' => ! $isActive,
                        ])>{{ $item['label'] }}</a>
                    @else
                        <div class="group relative">
                            <a href="{{ route($sectionKey . '.index') }}" @class([
                                'inline-flex items-center gap-1 text-[13px] font-medium transition-colors',
                                'font-semibold text-[#A82B1B] dark:text-[#FFBA40]' => $isActive,
                                'text-[#3E5160] hover:text-[#A82B1B] dark:text-[#C2C7CC] dark:hover:text-[#FFBA40]' => ! $isActive,
                            ]) aria-haspopup="true">
                                {{ $item['label'] }}
                                <x-portal.icon name="chevron-down" class="text-[14px] transition-transform group-hover:rotate-180" />
                            </a>

                            <div
                                class="invisible absolute left-0 top-full z-50 w-72 pt-2 opacity-0 transition-opacity group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <div
                                    class="max-h-[min(70vh,32rem)] overflow-y-auto rounded-2xl border border-[#E6EAEF] bg-white p-2 shadow-[0_10px_30px_-12px_rgba(0,48,73,0.25)] dark:border-[#1E3A52] dark:bg-[#021D31]">
                                    @foreach ($children as $child)
                                        @php
                                            $childExternal = Navigation::isExternal($child);
                                            $childName = $child['route'] ?? $sectionKey . '.' . $child['slug'];
                                            $childActive = ! $childExternal && ($current === $childName || str_starts_with($current, $childName . '.'));
                                        @endphp
                                        @if (! empty($child['group']) && $child['group'] !== $lastGroup)
                                            <p class="px-3 pb-1 pt-2 text-[10px] font-bold uppercase tracking-[0.08em] text-[#94A3B8]">{{ $child['group'] }}</p>
                                            @php $lastGroup = $child['group']; @endphp
                                        @endif
                                        <a href="{{ Navigation::href($sectionKey, $child) }}" @if ($childExternal) target="_blank" rel="noopener noreferrer" @endif @class([
                                            'block rounded-xl px-3 py-2 text-[13px] leading-5 transition-colors',
                                            'bg-[#F8E7E4] font-semibold text-[#A82B1B] dark:bg-[rgba(255,186,64,0.15)] dark:text-[#FFBA40]' => $childActive,
                                            'text-[#3E5160] hover:bg-[#F8E7E4] hover:text-[#A82B1B] dark:text-[#C2C7CC] dark:hover:bg-[rgba(6,33,53,0.7)] dark:hover:text-[#FFBA40]' => ! $childActive,
                                        ]) @if ($childActive) aria-current="page" @endif>{{ $child['label'] }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <x-portal.theme-toggle />

                <a href="{{ route('home') }}#helpdesk" class="hidden items-center gap-2 rounded-xl bg-[#ECA328] px-4 py-2.5 text-[12px] font-bold text-[#1F1608] sm:inline-flex"><x-portal.icon name="headset" class="text-[16px]" />Kemitraan</a>

                <button type="button" id="bap-menu-button" aria-controls="bap-mobile-nav" aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#E6EAEF] bg-white xl:hidden dark:border-[#1E3A52] dark:bg-[#062135]">
                    <x-portal.icon name="menu-2" id="bap-menu-icon-open" class="text-[20px] text-[#003049] dark:text-[#CEE5FF]" />
                    <x-portal.icon name="x" id="bap-menu-icon-close" class="hidden text-[20px] text-[#003049] dark:text-[#CEE5FF]" />
                </button>
            </div>
        </div>

        <div id="bap-mobile-nav" class="hidden max-h-[calc(100dvh-7.25rem)] overflow-y-auto border-t border-[#EEF1F4] bg-white xl:hidden dark:border-[#1E3A52] dark:bg-[#000F1E]">
            <nav class="mx-auto flex w-full max-w-[1200px] flex-col px-4 py-3 sm:px-6" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" data-mobile-nav @class([
                    'rounded-xl px-3 py-3 text-[15px] font-medium',
                    'bg-[#F8E7E4] font-semibold text-[#A82B1B] dark:bg-[rgba(255,186,64,0.15)] dark:text-[#FFBA40]' => $current === 'home',
                    'text-[#003049] hover:bg-[#F8E7E4] dark:text-[#C2C7CC] dark:hover:bg-[rgba(6,33,53,0.7)]' => $current !== 'home',
                ]) @if ($current === 'home') aria-current="page" @endif>Beranda</a>

                @foreach (Navigation::primary() as $item)
                    @php
                        $isActive = str_starts_with($current, $item['match']);
                        $sectionKey = rtrim($item['match'], '.');
                        $isActive = $isActive || ($sectionKey === 'dokumen' && str_starts_with($current, 'informasi.'));
                        $children = Navigation::children($sectionKey);
                        $submenuId = 'bap-submenu-' . $sectionKey;
                        $lastGroup = null;
                    @endphp

                    @if (count($children) === 0)
                        <a href="{{ route($sectionKey . '.index') }}" data-mobile-nav @class([
                            'rounded-xl px-3 py-3 text-[15px] font-medium',
                            'bg-[#F8E7E4] font-semibold text-[#A82B1B] dark:bg-[rgba(255,186,64,0.15)] dark:text-[#FFBA40]' => $isActive,
                            'text-[#003049] hover:bg-[#F8E7E4] dark:text-[#C2C7CC] dark:hover:bg-[rgba(6,33,53,0.7)]' => ! $isActive,
                        ])>{{ $item['label'] }}</a>
                    @else
                        <div>
                            <div @class([
                                'flex items-center rounded-xl',
                                'bg-[#F8E7E4] dark:bg-[rgba(255,186,64,0.15)]' => $isActive,
                            ])>
                                <a href="{{ route($sectionKey . '.index') }}" data-mobile-nav @class([
                                    'flex-1 px-3 py-3 text-[15px] font-medium',
                                    'font-semibold text-[#A82B1B] dark:text-[#FFBA40]' => $isActive,
                                    'text-[#003049] dark:text-[#C2C7CC]' => ! $isActive,
                                ])>{{ $item['label'] }}</a>
                                <button type="button" data-submenu-control="{{ $submenuId }}"
                                    aria-controls="{{ $submenuId }}" aria-expanded="false"
                                    aria-label="Tampilkan submenu {{ $item['label'] }}"
                                    class="flex h-11 w-11 items-center justify-center text-[#5C6B7A] dark:text-[#94A3B8]">
                                    <x-portal.icon name="chevron-down" class="text-[16px] transition-transform" data-submenu-chevron />
                                </button>
                            </div>
                            <div id="{{ $submenuId }}" class="hidden pb-1 pl-3">
                                @foreach ($children as $child)
                                    @php
                                        $childExternal = Navigation::isExternal($child);
                                        $childName = $child['route'] ?? $sectionKey . '.' . $child['slug'];
                                        $childActive = ! $childExternal && ($current === $childName || str_starts_with($current, $childName . '.'));
                                    @endphp
                                    @if (! empty($child['group']) && $child['group'] !== $lastGroup)
                                        <p class="px-3 pb-1 pt-3 text-[10px] font-bold uppercase tracking-[0.08em] text-[#94A3B8]">{{ $child['group'] }}</p>
                                        @php $lastGroup = $child['group']; @endphp
                                    @endif
                                    <a href="{{ Navigation::href($sectionKey, $child) }}" @if ($childExternal) target="_blank" rel="noopener noreferrer" @endif data-mobile-nav @class([
                                        'block rounded-lg px-3 py-2.5 text-[14px]',
                                        'font-semibold text-[#A82B1B] dark:text-[#FFBA40]' => $childActive,
                                        'text-[#3E5160] dark:text-[#94A3B8]' => ! $childActive,
                                    ]) @if ($childActive) aria-current="page" @endif>{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>
        </div>
    </header>
</div>

<script src="{{ asset('assets/js/portal-header.js') }}?v={{ filemtime(public_path('assets/js/portal-header.js')) }}" defer></script>
