@props(['title', 'number' => null, 'date' => null, 'category' => null, 'status' => null, 'url' => null, 'format' => 'PDF', 'description' => null, 'size' => null])

@php
    $statusClasses = [
        'Berlaku' => 'bg-[#DCFCE7] text-[#166534] dark:bg-[rgba(34,197,94,0.2)] dark:text-[#86EFAC]',
        'Diubah' => 'bg-[#FEF3C7] text-[#B45309] dark:bg-[rgba(255,186,64,0.2)] dark:text-[#FFBA40]',
        'Dicabut' => 'bg-[#FEE2E2] text-[#991B1B] dark:bg-[rgba(165,0,5,0.4)] dark:text-[#FCA5A5]',
        'Proses' => 'bg-[#E0F2FE] text-[#075985] dark:bg-[rgba(175,202,223,0.2)] dark:text-[#CBE6FC]',
    ][$status] ?? 'bg-[#F1F5F9] text-[#334155] dark:bg-[#0B2233] dark:text-[#C2C7CC]';
@endphp

<article
    class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-5 shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] dark:border-[#1E3A52] sm:flex-row sm:items-center">
    <div class="flex min-w-0 items-start gap-4">
        <span
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F1F5F9] text-[#B45309] dark:bg-[#0B2233] dark:text-[#FFBA40]">
            <x-portal.icon :name="$format === 'PDF' ? 'file-type-pdf' : 'file-description'" class="h-5 w-5" />
        </span>

        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                @if ($category)
                    <span
                        class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#B45309] dark:text-[#FFBA40]">{{ $category }}</span>
                @endif
                @if ($status)
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusClasses }}">{{ $status }}</span>
                @endif
            </div>

            <h3 class="mt-1 text-[16px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $title }}
            </h3>

            @if ($description)
                <p class="mt-1 text-[13px] leading-5 text-[#475569] dark:text-[#C2C7CC]">{{ $description }}</p>
            @endif

            <dl class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-[12px] leading-5 text-[#64748B] dark:text-[#94A3B8]">
                @if ($number)
                    <div class="flex gap-1">
                        <dt>Nomor:</dt>
                        <dd class="font-medium text-[#475569] dark:text-[#C2C7CC]">{{ $number }}</dd>
                    </div>
                @endif
                @if ($date)
                    <div class="flex gap-1">
                        <dt>Tanggal:</dt>
                        <dd class="font-medium text-[#475569] dark:text-[#C2C7CC]">{{ $date }}</dd>
                    </div>
                @endif
                @if ($format)
                    <div class="flex gap-1">
                        <dt>Format:</dt>
                        <dd class="font-medium text-[#475569] dark:text-[#C2C7CC]">{{ $format }}</dd>
                    </div>
                @endif
                @if ($size)
                    <div class="flex gap-1">
                        <dt>Ukuran:</dt>
                        <dd class="font-medium text-[#475569] dark:text-[#C2C7CC]">{{ $size }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

    @if ($url)
        <a href="{{ $url }}" download
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full border border-[#E2E8F0] px-5 py-2.5 text-[13px] font-bold uppercase tracking-[0.05em] text-[#B45309] transition-colors hover:border-[#FCD34D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] dark:border-[#1E3A52] dark:text-[#FFBA40]">
            Unduh
        </a>
    @else
        <span
            class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#F1F5F9] px-5 py-2.5 text-[12px] font-semibold text-[#64748B] dark:bg-[#0B2233] dark:text-[#94A3B8]">
            Belum tersedia</span>
    @endif
</article>
