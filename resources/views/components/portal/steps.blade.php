@props(['steps' => [], 'numbered' => true, 'layout' => 'grid', 'numberFormat' => 'plain'])

@if (count($steps) > 0)
    @if ($layout === 'flow')
        <ol class="flex flex-col">
            @foreach ($steps as $index => $step)
                @php
                    $isFirst = $index === 0;
                    $isLast = $index === count($steps) - 1;
                @endphp
                <li class="grid grid-cols-[2rem_minmax(0,1fr)] items-stretch gap-x-4">
                    <div class="relative flex items-start justify-center">
                        @if (! $isLast)
                            <span
                                class="absolute left-1/2 top-4 bottom-0 w-0.5 -translate-x-1/2 bg-[#FFB630] dark:bg-[#FFBA40]"
                                aria-hidden="true"></span>
                        @endif
                        @if (! $isFirst)
                            <span
                                class="absolute left-1/2 top-0 h-4 w-0.5 -translate-x-1/2 bg-[#FFB630] dark:bg-[#FFBA40]"
                                aria-hidden="true"></span>
                        @endif
                        <span
                            class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#132C40] text-[12px] font-bold text-[#FFBA40] ring-4 ring-[#F8FAFC] dark:ring-[#001526]">
                            {{ $numbered ? ($numberFormat === 'padded' ? sprintf('%02d', $index + 1) : $index + 1) : '•' }}
                        </span>
                    </div>
                    <div @class(['min-w-0', 'pb-8' => ! $isLast])>
                        <h3 class="text-[16px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $step['title'] }}</h3>
                        @if (! empty($step['text']))
                            <p class="mt-2 max-w-2xl text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $step['text'] }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    @else
        <ol @class([
            'grid gap-4',
            'sm:grid-cols-2 lg:grid-cols-3' => count($steps) === 3,
            'sm:grid-cols-2 lg:grid-cols-4' => count($steps) >= 4,
            'sm:grid-cols-2' => count($steps) === 2,
        ])>
            @foreach ($steps as $index => $step)
                <li
                    class="relative flex flex-col rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-6 shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] dark:border-[#1E3A52]">
                    @if ($numbered)
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FEF3C7] text-[14px] font-bold text-[#B45309] dark:bg-[rgba(255,186,64,0.2)] dark:text-[#FFBA40]">
                            {{ $numberFormat === 'padded' ? sprintf('%02d', $index + 1) : $index + 1 }}
                        </span>
                        <h3 class="mt-4 text-[16px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $step['title'] }}</h3>
                    @else
                        <h3 class="text-[16px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $step['title'] }}</h3>
                    @endif

                    @if (! empty($step['text']))
                        <p class="mt-2 text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $step['text'] }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    @endif
@endif
