@props(['items' => []])

@if (count($items) > 1)
    <nav aria-label="Remah roti" class="border-b border-[#E2E8F0] bg-white/70 dark:border-[#1E3A52] dark:bg-[#001526]">
        <div class="mx-auto w-full max-w-[1280px] px-4 py-3 sm:px-6 lg:px-12">
            <ol class="flex flex-wrap items-center gap-1.5 text-[12px] leading-5 text-[#64748B] dark:text-[#94A3B8]">
                @foreach ($items as $index => $item)
                    <li class="flex items-center gap-1.5">
                        @if ($index > 0)
                            <span aria-hidden="true" class="text-[#CBD5E1] dark:text-[#475569]">/</span>
                        @endif
                        @if (! $loop->last && ! empty($item['url']))
                            <a href="{{ $item['url'] }}"
                                class="rounded transition-colors hover:text-[#B45309] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] dark:hover:text-[#FFBA40]">{{ $item['label'] }}</a>
                        @else
                            <span class="font-medium text-[#B45309] dark:text-[#FFBA40]" aria-current="page">{{ $item['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </nav>
@endif
