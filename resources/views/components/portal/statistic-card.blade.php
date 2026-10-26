@props(['value' => null, 'label', 'note' => null, 'icon' => null, 'pending' => false, 'emphasis' => false])

@php
    $iconName = $icon ?? 'shield';
@endphp

<div @class([
    'flex h-full flex-col rounded-2xl border p-6',
    'border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] dark:border-[#1E3A52]' => ! $emphasis,
    'border-[#FCD34D] bg-[#001E2E] text-white dark:border-[#1E3A52]' => $emphasis,
])>
    <span @class([
        'flex h-11 w-11 items-center justify-center rounded-xl',
        'bg-[#FEF3C7] text-[#B45309] dark:bg-[rgba(255,186,64,0.18)] dark:text-[#FFBA40]' => ! $emphasis,
        'bg-[rgba(255,186,64,0.18)] text-[#FFBA40]' => $emphasis,
    ])>
        <x-portal.icon :name="$iconName" class="h-5 w-5" />
    </span>

    <p @class([
        'mt-4 font-bold',
        'text-[32px] leading-[38px] text-[#001E2E] dark:text-[#FFBA40]' => ! $emphasis,
        'text-[40px] leading-[44px] tracking-tight text-[#FFBA40]' => $emphasis,
    ])>
        {{ $pending ? 'Belum dipublikasikan' : $value }}
    </p>

    <p @class([
        'mt-1 text-[14px] font-semibold leading-[21px]',
        'text-[#334155] dark:text-[#CEE5FF]' => ! $emphasis,
        'text-white' => $emphasis,
    ])>{{ $label }}</p>

    @if ($note)
        <p @class([
            'mt-2 text-[12px] leading-[19px]',
            'text-[#64748B] dark:text-[#94A3B8]' => ! $emphasis,
            'text-[#C2C7CC]' => $emphasis,
        ])>{{ $note }}</p>
    @endif
</div>
