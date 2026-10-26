@props(['section' => null, 'current' => null])

@php
    use App\Content\Navigation;

    $sectionKey = $section;
    $children = Navigation::children($sectionKey);
@endphp

@if (count($children) > 1)
    <nav aria-label="Halaman lain di seksi ini"
        class="biro-section-nav sticky z-40 border-b border-[#E2E8F0] bg-white/95 shadow-[0_1px_2px_0_rgba(0,0,0,0.04)] backdrop-blur-[6px] dark:border-[#1E3A52] dark:bg-[rgba(0,21,38,0.95)] dark:backdrop-blur-[12px]">
        <div class="mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
            <ul class="-mx-1 flex snap-x gap-1 overflow-x-auto py-3 [scrollbar-width:thin]">
                @foreach ($children as $child)
                    @php
                        $external = Navigation::isExternal($child);
                        $routeName = $child['route'] ?? $sectionKey . '.' . $child['slug'];
                        $isCurrent = ! $external && $current === $routeName;
                    @endphp
                    <li class="snap-start">
                        <a href="{{ Navigation::href($sectionKey, $child) }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif @class([
                            'inline-block whitespace-nowrap rounded-full px-4 py-2 text-[13px] font-medium transition-colors',
                            'bg-[#FEF3C7] font-semibold text-[#B45309] dark:bg-[rgba(255,186,64,0.15)] dark:text-[#FFBA40]' => $isCurrent,
                            'text-[#475569] hover:bg-[#F8FAFC] dark:text-[#94A3B8] dark:hover:bg-[rgba(6,33,53,0.7)] dark:hover:text-[#CEE5FF]' => ! $isCurrent,
                        ]) @if ($isCurrent) aria-current="page" @endif>{{ $child['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
@endif
