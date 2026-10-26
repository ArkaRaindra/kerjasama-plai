@props(['title' => null, 'tone' => 'info', 'icon' => null])

@php
    $tones = [
        'info' => 'border-[#BAE6FD] bg-[#F0F9FF] text-[#0C4A6E] dark:border-[#1E3A52] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#CBE6FC]',
        'warning' => 'border-[#FCD34D] bg-[#FEF3C7] text-[#92400E] dark:border-[#1E3A52] dark:bg-[rgba(255,186,64,0.12)] dark:text-[#FFBA40]',
        'danger' => 'border-[#FCA5A5] bg-[#FEF2F2] text-[#991B1B] dark:border-[rgba(165,0,5,0.5)] dark:bg-[rgba(165,0,5,0.2)] dark:text-[#FCA5A5]',
        'success' => 'border-[#86EFAC] bg-[#F0FDF4] text-[#166534] dark:border-[#1E3A52] dark:bg-[rgba(34,197,94,0.12)] dark:text-[#86EFAC]',
    ];

    $defaultIcon = [
        'info' => 'shield-check',
        'warning' => 'alert-triangle',
        'danger' => 'alert-circle',
        'success' => 'circle-check',
    ][$tone];

    $iconName = $icon ?? $defaultIcon;
@endphp

<div class="flex items-start gap-3 rounded-2xl border p-5 {{ $tones[$tone] ?? $tones['info'] }}">
    <x-portal.icon :name="$iconName" class="mt-0.5 h-5 w-5 shrink-0" />
    <div class="text-[14px] leading-[23px]">
        @if ($title)
            <p class="mb-1 text-[15px] font-bold">{{ $title }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
