@props(['role', 'name' => null, 'description' => null, 'division' => null, 'image' => null])

<div
    class="flex h-full flex-col rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-6 shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] dark:border-[#1E3A52]">
    @if ($image)
        <img src="{{ $image }}" alt="{{ $name ?? $role }}" class="h-20 w-20 rounded-full object-cover">
    @else
        <span
            class="flex h-20 w-20 items-center justify-center rounded-full bg-[#F1F5F9] text-[22px] font-bold text-[#94A3B8] dark:bg-[#0B2233] dark:text-[#475569]"
            aria-hidden="true">
            {{ mb_substr($role, 0, 1) }}
        </span>
    @endif

    <p class="mt-4 text-[16px] font-bold leading-[22px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $role }}</p>

    @if ($name)
        <p class="mt-1 text-[14px] leading-[20px] text-[#B45309] dark:text-[#FFBA40]">{{ $name }}</p>
    @endif

    @if ($division)
        <p class="mt-1 text-[12px] uppercase tracking-[0.06em] text-[#64748B] dark:text-[#94A3B8]">{{ $division }}</p>
    @endif

    @if ($description)
        <p class="mt-3 text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $description }}</p>
    @endif
</div>
