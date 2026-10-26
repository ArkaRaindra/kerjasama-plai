@props(['icon' => null, 'title', 'text' => null, 'url' => null, 'linkLabel' => null, 'tone' => 'gold', 'eyebrow' => null, 'bullets' => [], 'footer' => null])
@php
    $tileClasses = [
        'gold' => 'bg-[#FEF3C7] text-[#B45309] dark:bg-[rgba(255,186,64,0.18)] dark:text-[#FFBA40]',
        'navy' => 'bg-[#E0F2FE] text-[#003049] dark:bg-[rgba(175,202,223,0.2)] dark:text-[#CBE6FC]',
        'blue' => 'bg-[#E0F2FE] text-[#0284C7] dark:bg-[rgba(175,202,223,0.2)] dark:text-[#CBE6FC]',
        'red' => 'bg-[#FEE2E2] text-[#991B1B] dark:bg-[rgba(165,0,5,0.35)] dark:text-[#FCA5A5]',
    ][$tone] ?? 'bg-[#F1F5F9] text-[#334155] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#CEE5FF]';
    $tag = $url ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($url) href="{{ $url }}" @endif {{ $attributes->class([
    'biro-info-card biro-tone-'.$tone,
    'group flex h-full flex-col rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-6 shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] transition-colors dark:border-[#1E3A52]',
    'hover:border-[#FCD34D] hover:shadow-[0_10px_30px_-18px_rgba(0,0,0,0.4)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] dark:hover:bg-[rgba(6,33,53,0.9)]' => (bool) $url,
]) }}>
    @if ($icon)<span class="biro-icon-tile flex h-11 w-11 items-center justify-center rounded-xl {{ $tileClasses }}"><x-portal.icon :name="$icon" class="text-[22px]" /></span>@endif
    @if ($eyebrow)<p class="biro-eyebrow card-eyebrow">{{ $eyebrow }}</p>@endif
    <h3 class="text-[17px] font-semibold leading-[24px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $title }}</h3>
    @if ($text)<p class="biro-card-description text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $text }}</p>@endif
    @if ($bullets)<ul class="biro-card-bullets">@foreach ($bullets as $bullet)<li><x-portal.icon name="circle-check" class="text-[15px]" /><span>{{ $bullet }}</span></li>@endforeach</ul>@endif
    @if ($footer)<p class="biro-card-footer">{{ $footer }}</p>@endif
    @if ($url && $linkLabel)<span class="biro-card-link mt-auto inline-flex items-center gap-1.5 pt-5 text-[13px] font-bold text-[#B45309] dark:text-[#FFBA40]">{{ $linkLabel }} <x-portal.icon name="arrow-right" class="text-[14px]" /></span>@endif
</{{ $tag }}>
