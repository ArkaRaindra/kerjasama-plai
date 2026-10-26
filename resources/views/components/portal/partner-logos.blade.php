@props(['partners' => []])
@if (count($partners) > 0)
    <ul class="ks-partner-logos" aria-label="Logo mitra kolaborasi">
        @foreach ($partners as $partner)
            <li class="ks-partner-logo">
                <img src="{{ $partner['image'] }}" alt="Logo {{ $partner['name'] }}" width="240" height="88" loading="lazy" decoding="async">
            </li>
        @endforeach
    </ul>
@endif
