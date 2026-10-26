@props(['label' => null, 'title', 'description' => null, 'align' => 'left', 'icon' => null, 'size' => 'default'])
<div {{ $attributes->class(['biro-heading w-full max-w-3xl', 'mx-auto text-center' => $align === 'center', 'text-left' => $align !== 'center']) }}>
    @if ($label)<p class="mb-3 text-[11px] font-bold uppercase tracking-[0.12em] text-[#A82B1B] dark:text-[#FFBA40]">{{ $label }}</p>@endif
    <h2 @class([
        'font-bold leading-tight tracking-[-0.025em] text-[#001E2E] dark:text-[#CEE5FF]',
        'text-xl uppercase sm:text-[30px] sm:leading-9 lg:text-[34px]' => $size !== 'compact',
        'text-[22px] sm:text-[24px]' => $size === 'compact',
    ])>{{ $title }}</h2>
    @if ($description)<p class="mt-3 text-[14px] leading-[23px] text-[#475569] sm:text-[16px] dark:text-[#C2C7CC]">{{ $description }}</p>@endif
</div>
