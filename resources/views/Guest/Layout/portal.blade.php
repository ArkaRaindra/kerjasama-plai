<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $seoTitle = $meta['title'] ?? 'Biro Bisnis dan Kerja Sama PLAI BMD';
        $seoDescription = $meta['description'] ?? 'Portal informasi Biro Bisnis dan Kerja Sama Politeknik Artificial Intelligence Budi Mulia Dua.';
        $canonical = $meta['canonical'] ?? url()->current();
        $ogImage = $meta['image'] ?? asset('assets/images/og_image_l.png');
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Biro Bisnis dan Kerja Sama PLAI BMD">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/offline.css') }}">
    @endif

    <link rel="stylesheet" href="{{ asset('assets/css/portal.css') }}?v={{ filemtime(public_path('assets/css/portal.css')) }}">

    <link rel="stylesheet" href="{{ asset('assets/css/kerjasama.css') }}?v={{ filemtime(public_path('assets/css/kerjasama.css')) }}">

    <script>
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    <style>
        html {
            background: #F5F5F5;
        }

        html.dark {
            background: #001526;
        }
    </style>
</head>

<body class="kerjasama-site overflow-x-hidden font-sans bg-[#F5F5F5] text-[#001E2E] antialiased dark:bg-[#001526] dark:text-[#CEE5FF]">

    <a href="#konten-utama"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#FFB630] focus:px-5 focus:py-3 focus:text-[#001E2E]">Lompat
        ke konten utama</a>

    @include('Guest.Main.parts.header')

    <main id="konten-utama">
        @yield('konten')
    </main>

    @include('Portal.parts.footer')

    @stack('js_portal')

    @include('Portal.parts.scripts')
</body>

</html>
