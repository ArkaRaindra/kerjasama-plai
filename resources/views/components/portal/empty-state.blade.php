@props(['title' => null, 'message' => null, 'icon' => null])

@php
    $iconName = $icon ?? 'book';
@endphp

<div
    class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-[#CBD5E1] bg-white/60 px-6 py-12 text-center dark:border-[#1E3A52] dark:bg-[rgba(6,33,53,0.5)]">
    <span
        class="flex h-12 w-12 items-center justify-center rounded-full bg-[#F1F5F9] text-[#B45309] dark:bg-[#0B2233] dark:text-[#FFBA40]">
        <x-portal.icon :name="$iconName" class="h-5 w-5" />
    </span>

    <p class="text-[16px] font-semibold leading-[23px] text-[#001E2E] dark:text-[#CEE5FF]">
        {{ $title ?? 'Belum ada konten pada bagian ini' }}</p>

    <p class="max-w-lg text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">
        {{ $message ?? 'Informasi akan diperbarui oleh Biro Bisnis dan Kerja Sama.' }}</p>

    {{ $slot }}
</div>
