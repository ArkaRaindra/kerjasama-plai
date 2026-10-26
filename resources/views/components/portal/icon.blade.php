@props(['name', 'class' => 'text-[20px]'])

@php
    $aliases = [
        'icon-badge-bnn' => 'shield-check',
        'icon-badge-edukasi' => 'book',
        'icon-badge-reasons' => 'bulb',
        'icon-badge-cta' => 'speakerphone',
        'icon-badge-program' => 'calendar-event',
        'icon-badge-berita' => 'news',
        'icon-stat-eye' => 'eye',
        'icon-stat-shield' => 'shield',
        'icon-modul1' => 'pill',
        'icon-modul2' => 'brain',
        'icon-modul3' => 'first-aid-kit',
        'icon-modul4' => 'gavel',
        'icon-pillars' => 'building-community',
        'icon-pdf' => 'file-type-pdf',
        'icon-date' => 'calendar',
        'icon-arrow-gold' => 'arrow-right',
        'icon-arrow-baca' => 'arrow-right',
        'icon-arrow-baca-c2' => 'arrow-right',
        'icon-theme' => 'moon',
        'icon-theme-light' => 'sun',
        'icon-pin' => 'map-pin',
        'icon-phone' => 'phone',
        'icon-mail' => 'mail',
        'icon-menu' => 'menu-2',
        'icon-chevron' => 'chevron-down',
        'icon-social' => 'share',
        'icon-card1' => 'speakerphone',
        'icon-card2' => 'flask',
        'icon-card3' => 'heart-handshake',
        'icon-cta-arrow' => 'arrow-right',
        'icon-cta-shield' => 'shield-check',
        'icon-hero-eye' => 'eye',
        'icon-hero-megaphone' => 'speakerphone',
        'megaphone' => 'speakerphone',
        'flags' => 'flag-3',
    ];

    $resolved = (string) $name;
    for ($i = 0; $i < 3; $i++) {
        if (str_starts_with($resolved, 'ti-')) {
            $resolved = substr($resolved, 3);
        }
        if (isset($aliases[$resolved])) {
            $resolved = $aliases[$resolved];
            continue;
        }
        break;
    }
    // Font icons use text size; translate dimensions left over from SVG calls.
    $sizeClasses = [
        'h-3' => 'text-[12px]',
        'h-3.5' => 'text-[14px]',
        'h-4' => 'text-[16px]',
        'h-5' => 'text-[20px]',
        'h-6' => 'text-[24px]',
        'h-7' => 'text-[28px]',
        'h-8' => 'text-[32px]',
    ];
    $classes = preg_split('/\s+/', trim($class), -1, PREG_SPLIT_NO_EMPTY);
    $fontSize = 'text-[20px]';
    foreach ($classes as $token) {
        if (isset($sizeClasses[$token])) $fontSize = $sizeClasses[$token];
    }
    $classes = array_values(array_filter($classes, fn ($token) => ! preg_match('/^[hw]-(?:3(?:\.5)?|[4-8])$/', $token)));
    if ($fontSize && ! preg_match('/(?:^|\s)text-(?:\[\d|xs|sm|base|lg|[2-9]?xl)/', implode(' ', $classes))) {
        $classes[] = $fontSize;
    }
    $class = implode(' ', $classes);
@endphp

<i {{ $attributes->merge(['class' => 'portal-icon ti ti-' . $resolved . ' ' . $class, 'aria-hidden' => 'true']) }}></i>
