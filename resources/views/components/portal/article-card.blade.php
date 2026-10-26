@props(['title', 'excerpt' => null, 'category' => null, 'date' => null, 'url' => null, 'image' => null])

<article
    class="flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] dark:border-[#1E3A52]">
    <div class="relative h-44 shrink-0 overflow-hidden bg-[#0B2233] dark:bg-[#021D31]">
        @if ($image)
            <img src="{{ $image }}" alt="" class="h-full w-full object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center text-[#ECA328]">
                <x-portal.icon name="news" class="h-8 w-8" />
            </span>
        @endif
        <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(0,21,38,0.85)_0%,rgba(0,21,38,0)_70%)]"></div>
        @if ($category)
            <span
                class="absolute left-3 top-3 rounded-full bg-[#FFB630] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.05em] text-[#001E2E]">{{ $category }}</span>
        @endif
        @if ($date)
            <div class="absolute bottom-3 left-3 flex items-center gap-1.5 text-white/90">
                <x-portal.icon name="calendar" class="h-3.5 w-3.5" />
                <span class="text-[12px] leading-[18px]">{{ $date }}</span>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3
            class="text-[17px] font-semibold leading-[24px] text-[#001E2E] dark:text-[#CEE5FF]">
            {{ $title }}
        </h3>
        @if ($excerpt)
            <p class="mt-2 text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $excerpt }}
            </p>
        @endif

        @if ($url)
            <a href="{{ $url }}"
                class="mt-auto inline-flex items-center gap-1.5 pt-5 text-[13px] font-bold text-[#B45309] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] dark:text-[#FFBA40]">
                Baca selengkapnya
                <x-portal.icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        @endif
    </div>
</article>
