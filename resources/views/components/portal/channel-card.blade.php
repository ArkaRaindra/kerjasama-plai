@props(['title', 'text' => null, 'url' => null, 'linkLabel' => null, 'icon' => null, 'priority' => null, 'tone' => 'default'])

@php
    $shell = [
        'urgent' => 'border-[#FCA5A5] bg-[#FEF2F2] dark:bg-[rgba(127,29,29,0.35)] dark:border-[#7F1D1D]',
        'gold' => 'border-[#FCD34D] bg-[#FFFBEB] dark:bg-[rgba(255,186,64,0.12)] dark:border-[#1E3A52]',
        'default' => 'border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] dark:border-[#1E3A52]',
    ][$tone] ?? 'border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] dark:border-[#1E3A52]';

    $tag = $url ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($url) href="{{ $url }}" @endif
    @class([
        'group flex h-full flex-col rounded-3xl border p-6 transition-transform duration-200',
        $shell,
        'hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40]' => $url,
    ])>
    <div class="flex items-start justify-between gap-3">
        @if ($icon)
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#132C40] text-[#FFBA40]">
                <x-portal.icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif
        @if ($priority)
            <span class="rounded-full bg-[#132C40] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-[#FFBA40]">
                {{ $priority }}
            </span>
        @endif
    </div>

    <h3 class="mt-5 text-[18px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $title }}</h3>
    @if ($text)
        <p class="mt-2 flex-1 text-[13px] leading-5 text-[#475569] dark:text-[#C2C7CC]">{{ $text }}</p>
    @endif

    @if ($url && $linkLabel)
        <span class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-bold text-[#B45309] dark:text-[#FFBA40]">
            {{ $linkLabel }}
            <x-portal.icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
        </span>
    @endif
</{{ $tag }}>
