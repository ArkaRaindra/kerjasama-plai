@props(['paragraphs' => []])

<div class="flex flex-col gap-4">
    @foreach ($paragraphs as $paragraph)
        <p class="text-[15px] leading-7 text-[#334155] dark:text-[#C2C7CC]">{{ $paragraph }}</p>
    @endforeach

    {{ $slot }}
</div>
