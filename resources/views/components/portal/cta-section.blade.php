@props(['label' => null, 'title', 'description' => null, 'primaryLabel' => null, 'primaryUrl' => null, 'secondaryLabel' => null, 'secondaryUrl' => null, 'tone' => 'red'])

@php
    $backgrounds = [
        'red' => 'bg-[linear-gradient(90deg,rgba(147,0,10,1)_0%,rgba(165,0,5,1)_50%,rgba(147,0,10,1)_100%)] dark:shadow-[0_0_50px_0_rgba(165,0,5,0.4)]',
        'gold' => 'bg-[linear-gradient(90deg,rgba(146,90,4,1)_0%,rgba(180,120,10,1)_50%,rgba(146,90,4,1)_100%)] dark:shadow-[0_0_50px_0_rgba(180,120,10,0.35)]',
        'navy' => 'bg-[linear-gradient(90deg,rgba(0,30,46,1)_0%,rgba(0,52,80,1)_50%,rgba(0,30,46,1)_100%)] dark:shadow-[0_0_50px_0_rgba(0,21,38,0.6)]',
    ];

    $bodyColors = [
        'red' => 'text-[#FFE4E6] dark:text-[#FFDAD6]',
        'gold' => 'text-[#FEF3C7] dark:text-[#FDE68A]',
        'navy' => 'text-[#C2C7CC] dark:text-[#C2C7CC]',
    ];
@endphp

<section class="px-4 py-10 sm:px-6 lg:px-12">
    <div
        class="relative mx-auto flex w-full max-w-[1280px] flex-col items-center overflow-hidden rounded-2xl {{ $backgrounds[$tone] ?? $backgrounds['red'] }} p-8 text-center shadow-[0_10px_30px_-15px_rgba(0,0,0,0.4)] sm:p-10">
        <span
            class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[rgba(251,191,36,0.2)] blur-[32px]"></span>
        <span
            class="pointer-events-none absolute -right-24 top-[60px] h-96 w-96 rounded-full bg-[rgba(175,202,223,0.15)] blur-[32px]"></span>

        <h2
            class="relative max-w-3xl text-[24px] font-bold uppercase leading-tight text-white sm:text-[32px] lg:text-[38px]">
            {{ $title }}
        </h2>

        @if ($description)
            <p class="relative mt-3 max-w-2xl text-[15px] leading-[24px] {{ $bodyColors[$tone] ?? $bodyColors['red'] }}">
                {{ $description }}</p>
        @endif

        @if ($primaryUrl || $secondaryUrl)
            <div class="relative mt-8 flex w-full flex-col items-center justify-center gap-3 sm:w-auto sm:flex-row sm:gap-4">
                @if ($primaryUrl && $primaryLabel)
                    <a href="{{ $primaryUrl }}"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#FFB630] px-8 py-4 text-center text-[14px] font-bold uppercase tracking-[0.05em] text-[#001E2E] transition-transform hover:scale-[1.02] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto dark:bg-[#FFBA40] dark:shadow-[0_0_20px_0_rgba(255,186,64,0.5)]">
                        {{ $primaryLabel }}
                    </a>
                @endif

                @if ($secondaryUrl && $secondaryLabel)
                    <a href="{{ $secondaryUrl }}"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[rgba(0,0,0,0.3)] px-8 py-4 text-center text-[14px] font-bold uppercase tracking-[0.05em] text-white transition-colors hover:bg-[rgba(0,0,0,0.45)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto">
                        {{ $secondaryLabel }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
