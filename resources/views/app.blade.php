<!DOCTYPE html>
<html xmlns:livewire="https://www.w3.org/1999/html" lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Nashville Airports Limo" />
    <meta name="google-site-verification" content="" />
    <meta name="publisher" content="Nashville Airports Limo" />

    <!-- <title>@yield('title')</title> -->

    <meta property="og:image" content="{{ asset('img/favicon.png') }}" />
    <meta property="og:url" content="https://nashvilleairportslimo.com" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="en_US" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Nashville Airport Limo" />
    <meta name="twitter:description"
        content="Enjoy top-tier luxury with the best limo service in Nashville. Book your Nashville luxury limousine for a comfortable and stylish ride today" />
    <meta name="twitter:image" content="{{ asset('img/favicon.png') }}" />
    <meta name="twitter:url" content="https://nashvilleairportslimo.com" />

    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('img/favicon.png') }}" />
    @php
    $canonicalUrl = url()->current();
    // Remove trailing slash from all URLs
    $canonicalUrl = rtrim($canonicalUrl, '/');
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />

    @stack('preloads')

    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    @livewireStyles

    {{-- Inline critical CSS to prevent FOUC before Bootstrap loads --}}
    <style>
        /* Bootstrap critical: prevent carousel flash + nav collapse on mobile */
        .collapse:not(.show){display:none}
        .carousel-item{display:none}.carousel-item.active,.carousel-item-next,.carousel-item-prev{display:block}
        @media(min-width:992px){.d-lg-none{display:none!important}}
    </style>

    {{-- Google Fonts: non-blocking --}}
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700&display=swap"
        as="style" onload="this.onload=null;this.rel='stylesheet'" crossorigin />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700&display=swap" rel="stylesheet" />
    </noscript>

    {{-- Bootstrap CSS: non-blocking (preloader hides FOUC while it downloads) --}}
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        as="style" onload="this.onload=null;this.rel='stylesheet'"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <noscript>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    </noscript>

    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}" />

    {{-- Deferred: icons and theme colours not needed for above-the-fold render --}}
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        as="style" onload="this.onload=null;this.rel='stylesheet'" crossorigin />
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    </noscript>

    <link rel="preload" href="{{ asset('css/color-default.min.css') }}"
        as="style" onload="this.onload=null;this.rel='stylesheet'" />
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/color-default.min.css') }}" />
    </noscript>

    <style>
        /* NProgress bar – inlined to avoid a render-blocking request */
        #nprogress{pointer-events:none}#nprogress .bar{background:linear-gradient(45deg,#b69148,#e8b470)!important;position:fixed;z-index:1031;top:0;left:0;width:100%;height:2px}#nprogress .peg{display:block;position:absolute;right:0;width:100px;height:100%;box-shadow:0 0 10px #b69148,0 0 5px #b69148;opacity:1;transform:rotate(3deg) translate(0,-4px)}#nprogress .spinner{display:block;position:fixed;z-index:1031;top:15px;right:15px}#nprogress .spinner-icon{width:18px;height:18px;box-sizing:border-box;border:2px solid transparent;border-top-color:#b69148;border-left-color:#b69148;border-radius:50%;animation:nprogress-spinner .4s linear infinite}.nprogress-custom-parent{overflow:hidden;position:relative}.nprogress-custom-parent #nprogress .bar,.nprogress-custom-parent #nprogress .spinner{position:absolute}@keyframes nprogress-spinner{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}
    </style>

    @if (app()->isProduction())
        <script type="text/javascript">
            window.$crisp = [];
            window.CRISP_WEBSITE_ID = "814f8504-23dc-44c4-b98c-87c1ac90f482";

            (function () {
                let crispLoaded = false;

                function loadCrisp() {
                    if (crispLoaded) return;
                    crispLoaded = true;

                    const s = document.createElement("script");
                    s.src = "https://client.crisp.chat/l.js";
                    s.async = true;
                    document.head.appendChild(s);
                }

                const triggerEvents = ["pointerdown", "keydown", "touchstart", "scroll"];
                const loadOnce = () => {
                    loadCrisp();
                    triggerEvents.forEach((evt) => window.removeEventListener(evt, loadOnce, listenerOptions));
                };
                const listenerOptions = { passive: true, once: true };

                triggerEvents.forEach((evt) => window.addEventListener(evt, loadOnce, listenerOptions));

                // Fallback: load after initial page settle.
                window.setTimeout(loadCrisp, 8000);
            })();
        </script>
    @endif

</head>


<body>
    <livewire:components.header />
    {{ $slot }}
    <livewire:components.footer />

    @livewireScripts


    <script>
        document.addEventListener("livewire:navigated", () => {
            if (window.dataLayer) {
                window.dataLayer.push({
                    event: "pageview",
                    page_path: window.location.pathname,
                    page_title: document.title,
                });
            }
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"
        crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/nprogress.js') }}" defer></script>
    <script src="{{ asset('js/custom.min.js') }}" defer></script>
    <script src="{{ asset('js/include.min.js') }}" defer></script>

    <script>
        document.getElementById("currentYear").textContent =
            new Date().getFullYear();
    </script>

    <script defer>
        document.addEventListener("livewire:navigated", () => {
            let canonical = document.querySelector('link[rel="canonical"]');

            // If tag doesn't exist, create it
            if (!canonical) {
                canonical = document.createElement("link");
                canonical.setAttribute("rel", "canonical");
                document.head.appendChild(canonical);
            }

            // Get current URL and remove trailing slashes from all URLs
            let url = window.location.href;

            // Remove trailing slash if present
            if (url.endsWith('/')) {
                url = url.slice(0, -1);
            }

            canonical.setAttribute("href", url);
        });
    </script>

    @if (request()->routeIs('home') || request()->routeIs('our-fleet'))
        <script defer>
            const vehicleImages = {
                1: {
                    ext: '/img/our-fleet/hyundai-genesis.webp',
                    int: '/img/our-fleet/hyundai-genesis-int.webp'
                },
                2: {
                    ext: '/img/our-fleet/lincoln-mkt.webp',
                    int: '/img/our-fleet/lincoln-mkt-int.webp'
                },
                3: {
                    ext: '/img/our-fleet/cadillac-xts.webp',
                    int: '/img/our-fleet/cadillac-xts-int.webp'
                },
                4: {
                    ext: '/img/our-fleet/mercedes-s550.webp',
                    int: '/img/our-fleet/mercedes-s550-int.webp'
                },
                5: {
                    ext: '/img/our-fleet/chevrolet-suburban.webp',
                    int: '/img/our-fleet/chevrolet-suburban-int.webp'
                },
                6: {
                    ext: '/img/our-fleet/cadillac-escalade.webp',
                    int: '/img/our-fleet/cadillac-escalade-int.webp'
                },
                7: {
                    ext: '/img/our-fleet/lincoln-town-stretch.webp',
                    int: '/img/our-fleet/lincoln-town-stretch-int.webp'
                },
                8: {
                    ext: '/img/our-fleet/lincoln-mkt-stretch.webp',
                    int: '/img/our-fleet/lincoln-mkt-stretch-int.webp'
                },
                9: {
                    ext: '/img/our-fleet/mercedes-sprinter.webp',
                    int: '/img/our-fleet/mercedes-sprinter-int.webp'
                },
                10: {
                    ext: '/img/our-fleet/escalade-limo.webp',
                    int: '/img/our-fleet/escalade-limo-int.webp'
                },
                11: {
                    ext: '/img/our-fleet/black-hummer-limo.webp',
                    int: '/img/our-fleet/black-hummer-limo-int.webp'
                },
                12: {
                    ext: '/img/our-fleet/mercedes-sprinter-limo.webp',
                    int: '/img/our-fleet/mercedes-sprinter-limo-int.webp'
                },
                13: {
                    ext: '/img/our-fleet/mini-bus-25-passengers.webp',
                    int: '/img/our-fleet/mini-bus-25-passengers-int.webp'
                },
                14: {
                    ext: '/img/our-fleet/44-passengers-bus.webp',
                    int: '/img/our-fleet/44-passengers-bus-int.webp'
                },
                15: {
                    ext: '/img/our-fleet/55-passengers-bus.webp',
                    int: '/img/our-fleet/55-passengers-bus-int.webp'
                }
            };

            function switchImage(cardNum, type) {
                const img = document.getElementById(`img${cardNum}`);
                if (!img || !vehicleImages[cardNum]) return;
                const buttons = img.closest('.card-image-section').querySelectorAll('.toggle-btn');

                img.src = vehicleImages[cardNum][type];
                buttons.forEach(btn => btn.classList.remove('active'));
                if (window.event && window.event.target) {
                    window.event.target.classList.add('active');
                }
            }
        </script>
    @endif

</body>

</html>
