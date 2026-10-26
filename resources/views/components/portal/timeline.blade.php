@props(['items' => []])

@if (count($items) > 0)
    <ol class="flex flex-col">
        @foreach ($items as $index => $item)
            @php
                $isFirst = $index === 0;
                $isLast = $index === count($items) - 1;
            @endphp
            <li class="grid grid-cols-[1rem_minmax(0,1fr)] items-stretch gap-x-4">
                <div class="relative flex items-start justify-center pt-1.5">
                    @if (! $isLast)
                        <span
                            class="absolute left-1/2 top-[14px] bottom-0 w-0.5 -translate-x-1/2 bg-[#E2E8F0] dark:bg-[#1E3A52]"
                            aria-hidden="true"></span>
                    @endif
                    @if (! $isFirst)
                        <span
                            class="absolute left-1/2 top-0 h-[14px] w-0.5 -translate-x-1/2 bg-[#E2E8F0] dark:bg-[#1E3A52]"
                            aria-hidden="true"></span>
                    @endif
                    <span
                        class="relative z-10 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#FFB630] ring-4 ring-white dark:bg-[#FFBA40] dark:ring-[#001E2E]"
                        aria-hidden="true"></span>
                </div>

                <div @class(['min-w-0', 'pb-6' => ! $isLast])>
                    @if (! empty($item['period']))
                        <p class="text-[12px] font-bold uppercase tracking-[0.06em] text-[#B45309] dark:text-[#FFBA40]">
                            {{ $item['period'] }}</p>
                    @endif

                    <h3 class="mt-1 text-[17px] font-semibold leading-[24px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $item['title'] }}</h3>

                    @if (! empty($item['text']))
                        <p class="mt-2 text-[14px] leading-[23px] text-[#475569] dark:text-[#C2C7CC]">{{ $item['text'] }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
@endif
