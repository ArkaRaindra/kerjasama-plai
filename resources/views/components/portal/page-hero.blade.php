@props(['label' => null, 'title', 'description' => null, 'icon' => null])
<section class="bg-[#F1F5F9] py-10 sm:py-12 dark:bg-[#001E2E]">
    <div class="mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12">
        @if ($label)<p class="mb-3 text-[11px] font-bold uppercase tracking-[0.12em] text-[#A82B1B] dark:text-[#FFBA40]">{{ $label }}</p>@endif
        <h1 class="max-w-4xl text-2xl font-bold uppercase leading-tight tracking-[-0.025em] text-[#001E2E] sm:text-[36px] sm:leading-9 lg:text-[44px] dark:text-[#CEE5FF]">{{ $title }}</h1>
        @if ($description)<p class="mt-4 max-w-3xl text-[15px] leading-7 text-[#334155] sm:text-[16px] dark:text-[#C2C7CC]">{{ $description }}</p>@endif
    </div>
</section>
