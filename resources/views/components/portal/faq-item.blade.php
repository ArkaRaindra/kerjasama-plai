@props(['items' => [], 'openFirst' => true, 'searchable' => false, 'idPrefix' => 'faq', 'openAll' => false, 'icon' => 'chevron-down'])

<div>
    @if ($searchable)
        <form role="search" class="mb-4" onsubmit="return false;">
            <label for="{{ $idPrefix }}-search" class="mb-2 block text-[13px] font-semibold text-[#003049] dark:text-[#CEE5FF]">Cari pertanyaan</label>
            <input id="{{ $idPrefix }}-search" type="search" data-faq-search="{{ $idPrefix }}"
                placeholder="Ketik kata kunci, misalnya mitra, HKI, atau biaya"
                oninput="bnFilterFaq(this)"
                class="w-full rounded-full border border-[#E2E8F0] bg-white px-4 py-3 text-[14px] text-[#1E293B] placeholder:text-[#94A3B8] focus:border-[#ECA328] focus:outline-none dark:border-[#1E3A52] dark:bg-[rgba(6,33,53,0.7)] dark:text-[#CEE5FF]">
        </form>
    @endif

    <div id="{{ $idPrefix }}-list" class="flex flex-col gap-3">
        @php $lastCategory = null; @endphp
        @foreach ($items as $index => $item)
            @php
                $panelId = $idPrefix . '-panel-' . $index;
                $isOpen = $openAll || ($openFirst && $index === 0);
                $category = $item['category'] ?? null;
                $haystack = trim(($category ? $category . ' ' : '') . ($item['question'] ?? '') . ' ' . ($item['answer'] ?? ''));
            @endphp

            @if ($category && $category !== $lastCategory)
                <h3 data-faq-category class="pt-2 text-[13px] font-bold uppercase tracking-[0.08em] text-[#A82B1B] dark:text-[#FFBA40]">{{ $category }}</h3>
                @php $lastCategory = $category; @endphp
            @endif

            <div data-faq-item data-faq-text="{{ $haystack }}"
                class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] dark:border-[#1E3A52]">
                <h4>
                    <button type="button" id="{{ $panelId }}-control" onclick="bnToggleFaq('{{ $panelId }}')"
                        aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="{{ $panelId }}"
                        class="flex w-full items-center justify-between gap-4 p-5 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ECA328]">
                        <span class="text-[15px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $item['question'] }}</span>
                        <x-portal.icon :name="$icon" id="{{ $panelId }}-chevron" @class([
                            'h-4 w-4 shrink-0 text-[#B45309] transition-transform dark:text-[#FFBA40]',
                            'rotate-180' => $isOpen,
                        ]) />
                    </button>
                </h4>

                <div id="{{ $panelId }}" @class(['border-t border-[#F1F5F9] px-5 pb-5 pt-4 dark:border-[#1E3A52]', 'hidden' => ! $isOpen])>
                    <p class="text-[14px] leading-[23px] text-[#475569] dark:text-[#C2C7CC]">{{ $item['answer'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <p id="{{ $idPrefix }}-empty" class="mt-4 hidden text-[14px] text-[#475569] dark:text-[#C2C7CC]" aria-live="polite">
        Tidak ada pertanyaan yang cocok dengan kata kunci itu.
    </p>
</div>
