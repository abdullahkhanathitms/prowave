<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ProWave Technologies — Custom Software & ERP Development')</title>
    <meta name="description" content="@yield('meta_description', 'ProWave Technologies is a software development company building custom business management systems, ERP platforms, web applications, and digital solutions.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph Metadata -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'ProWave Technologies — Your Vision. Our Technology.')">
    <meta property="og:description" content="@yield('meta_description', 'Building smarter businesses through custom software development, ERP systems, and practical digital solutions.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="ProWave Technologies">
    <meta property="og:image" content="{{ asset('assets/images/prowave-logo.jpg') }}">

    <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/prowave-logo.jpg') }}">

    <!-- Pre-paint Theme Initialization (prevents light/dark flash on navigation) -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('prowave-theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <!-- Corporate Typography: Plus Jakarta Sans & Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/prowave.css') }}">
</head>
<body>
    <x-navbar />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />

    <script src="{{ asset('assets/js/prowave.js') }}" defer></script>
</body>
</html>
