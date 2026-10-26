@props(['options' => [], 'current' => null, 'baseUrl' => null, 'queryKey' => 'kategori', 'label' => 'Saring', 'showSearch' => true, 'preserve' => []])

@if (count($options) > 1)
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-[12px] font-semibold uppercase tracking-[0.06em] text-[#64748B] dark:text-[#94A3B8]">{{ $label }}</span>

            <a href="{{ $baseUrl }}"
                class="inline-flex min-h-11 items-center rounded-full px-4 py-2.5 text-[13px] font-medium transition-colors {{ $current === null || $current === 'semua' ? 'bg-[#FFB630] font-bold text-[#001E2E]' : 'bg-white text-[#475569] hover:bg-[#F1F5F9] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#C2C7CC]' }}">
                Semua
            </a>

            @foreach ($options as $option)
                @php
                    $value = $option['value'] ?? $option;
                    $text = $option['label'] ?? $option;
                    $isActive = $current === $value;
                @endphp
                <a href="{{ request()->fullUrlWithQuery([$queryKey => $value]) }}"
                    class="inline-flex min-h-11 items-center rounded-full px-4 py-2.5 text-[13px] font-medium transition-colors {{ $isActive ? 'bg-[#FFB630] font-bold text-[#001E2E]' : 'bg-white text-[#475569] hover:bg-[#F1F5F9] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#C2C7CC]' }}">
                    {{ $text }}
                </a>
            @endforeach
        </div>

        @if ($showSearch)
        <form method="GET" action="{{ $baseUrl }}" class="flex w-full gap-2 sm:w-auto" role="search">
            @if ($current && $current !== 'semua')
                <input type="hidden" name="{{ $queryKey }}" value="{{ $current }}">
            @endif
            @foreach ($preserve as $preserved)
                @if (request($preserved))
                    <input type="hidden" name="{{ $preserved }}" value="{{ request($preserved) }}">
                @endif
            @endforeach
            <label for="filter-search" class="sr-only">Cari</label>
            <input id="filter-search" type="search" name="cari" value="{{ request('cari') }}"
                placeholder="Cari judul atau ringkasan"
                class="w-full rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] text-[#1E293B] placeholder:text-[#94A3B8] focus:border-[#FFBA40] focus:outline-none dark:border-[#1E3A52] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#CEE5FF] sm:w-64">
            <button type="submit"
                class="shrink-0 rounded-full bg-[#132C40] px-5 py-2 text-[13px] font-bold uppercase tracking-[0.05em] text-[#FFBA40] transition-colors hover:bg-[#0B2233]">Cari</button>
        </form>
        @endif
    </div>
@endif
