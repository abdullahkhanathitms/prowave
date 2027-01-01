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

    <!-- Pre-paint Theme Initialization (defaults to Light Mode; persists user preference) -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('prowave-theme');
                document.documentElement.setAttribute('data-theme', saved === 'dark' ? 'dark' : 'light');
            } catch (e) {}
        })();
    </script>

    <noscript>
        <style>.pw-preloader{display:none!important;}</style>
    </noscript>

    <!-- Corporate Typography: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/prowave.css') }}?v={{ filemtime(public_path('assets/css/prowave.css')) }}">
</head>
<body class="page-gradient">
    <!-- Branded Initial Preloader -->
    <div id="pwPreloader" class="pw-preloader" role="status" aria-live="polite" aria-label="Loading ProWave Technologies">
        <div class="pw-preloader-inner">
            <div class="pw-preloader-brand">
                <span class="pw-preloader-logo-wrap">
                    <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Technologies" width="52" height="52">
                </span>
                <div class="pw-preloader-text">
                    <span class="pw-preloader-name">ProWave</span>
                    <span class="pw-preloader-sub">Technologies</span>
                </div>
            </div>
            <div class="pw-preloader-track" aria-hidden="true">
                <span class="pw-preloader-bar"></span>
            </div>
        </div>
    </div>

    <x-navbar />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />

    @php
        $waFloatDigits = preg_replace('/\D+/', '', (string) config('prowave.contact.phone'));
        if (str_starts_with($waFloatDigits, '0')) {
            $waFloatDigits = '92' . substr($waFloatDigits, 1);
        }
    @endphp
    <a href="https://web.whatsapp.com/send?phone={{ $waFloatDigits }}"
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with ProWave Technologies on WhatsApp">
        <span class="whatsapp-float-icon" aria-hidden="true">
            <x-icon name="whatsapp" size="20" />
        </span>
        <span class="whatsapp-float-label">Chat with us</span>
    </a>

    <div class="live-modal" id="livePreviewModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="livePreviewTitle">
        <div class="live-modal-backdrop" data-live-close></div>
        <div class="live-modal-dialog">
            <div class="live-modal-bar">
                <div style="display: flex; align-items: center; gap: 0.7rem; min-width: 0;">
                    <span class="live-modal-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                    <strong id="livePreviewTitle" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Live Project Preview</strong>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <a id="livePreviewExternal" href="#" target="_blank" rel="noopener noreferrer" class="btn btn--glass btn--sm">
                        Open in New Tab
                        <x-icon name="external-link" size="14" />
                    </a>
                    <button type="button" class="btn btn--primary btn--sm" data-live-close aria-label="Close preview">Close</button>
                </div>
            </div>
            <div class="live-modal-frame-wrap">
                <iframe id="livePreviewFrame" src="about:blank" title="Live Project Preview" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <x-team-lightbox />

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>
    <script src="{{ asset('assets/js/prowave.js') }}?v={{ filemtime(public_path('assets/js/prowave.js')) }}" defer></script>
</body>
</html>
