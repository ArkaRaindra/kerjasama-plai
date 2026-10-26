@props(['text', 'attribution' => null, 'role' => null])

<figure class="relative overflow-hidden rounded-3xl border border-[#E2E8F0] bg-[#001E2E] px-6 py-8 text-white sm:px-10 sm:py-10 dark:border-[#1E3A52]">
    <span class="pointer-events-none absolute -top-4 left-4 font-heading text-[120px] leading-none text-[#FFBA40]/opacity-20" aria-hidden="true">"</span>
    <blockquote class="relative z-10 max-w-3xl text-[20px] font-medium leading-8 tracking-tight sm:text-[24px] sm:leading-9">
        {{ $text }}
    </blockquote>
    @if ($attribution || $role)
        <figcaption class="relative z-10 mt-6 text-[13px] text-[#C2C7CC]">
            @if ($attribution)
                <span class="font-semibold text-[#FFBA40]">{{ $attribution }}</span>
            @endif
            @if ($attribution && $role)
                <span class="mx-2 text-[#64748B]" aria-hidden="true">·</span>
            @endif
            @if ($role)
                <span>{{ $role }}</span>
            @endif
        </figcaption>
    @endif
</figure>
