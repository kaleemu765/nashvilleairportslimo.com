<!DOCTYPE html>
<html xmlns:livewire="https://www.w3.org/1999/html" lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="BMGroup Inc." />
    <meta name="google-site-verification" content="" />
    <meta name="publisher" content="ATL Airports Limo" />

    <!-- <title>@yield('title')</title> -->

    <meta property="og:image" content="https://atlairportslimo.com/favicon.jpg" />
    <meta property="og:url" content="https://atlairportslimo.com" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="en_US" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="ATL Airport Limo" />
    <meta name="twitter:description"
        content="Enjoy top-tier luxury with the best limo service in Atlanta. Book your ATL luxury limousine for a comfortable and stylish ride today" />
    <meta name="twitter:image" content="https://atlairportslimo.com/favicon.jpg" />
    <meta name="twitter:url" content="https://atlairportslimo.com" />

    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('favicon.jpg') }}" />
    @php
    $canonicalUrl = url()->current();
    // Remove trailing slash from all URLs
    $canonicalUrl = rtrim($canonicalUrl, '/');
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />

    <link rel="preload" href="{{ asset('img/slider/airport-transfers-made-easy.webp') }}" as="image" />
    <link rel="preload" href="{{ asset('img/services/sporting-events/why-choose-sporting-event-service.webp') }}"
        as="image" />
    <link rel="preload" href="{{ asset('img/pics/about-sec-home.webp') }}" as="image" />

    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    @livewireStyles

    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,700italic,400,800,700,600&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('css/nprogress.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/color-default.css') }}" />

    <style>
        #nprogress .bar {
            background: linear-gradient(45deg, #b69148, #e8b470) !important;
        }
    </style>

    @if (env('APP_ENV') === 'production')
    <script type="text/javascript">
        window.$crisp = [];
        window.CRISP_WEBSITE_ID = "814f8504-23dc-44c4-b98c-87c1ac90f482";
        (function () {
            d = document;
            s = d.createElement("script");
            s.src = "https://client.crisp.chat/l.js";
            s.async = 1;
            d.getElementsByTagName("head")[0].appendChild(s);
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
    <script src="{{ asset('js/custom.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('js/jquery.srcipts.min.js') }}" defer></script>
    <script src="{{ asset('js/include.js') }}" defer></script>

    <script>
        document.getElementById("currentYear").textContent =
            new Date().getFullYear();
    </script>

    <script>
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

    <script>
        const vehicleImages = {
            1: {
                ext: 'https://images.unsplash.com/photo-1560958089-b8a46dd52d60?w=600&h=500&fit=crop',
                int: 'https://images.unsplash.com/photo-1556505114-3a20e9e7f8bc?w=600&h=500&fit=crop'
            },
            2: {
                ext: 'https://images.unsplash.com/photo-1600186833058-a4a6b3e48948?w=600&h=500&fit=crop',
                int: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=500&fit=crop'
            },
            3: {
                ext: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=600&h=500&fit=crop',
                int: 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop'
            },
            4: {
                ext: 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop',
                int: 'https://images.unsplash.com/photo-1556505114-3a20e9e7f8bc?w=600&h=500&fit=crop'
            },
            5: {
                ext: 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop',
                int: 'https://images.unsplash.com/photo-1556505114-3a20e9e7f8bc?w=600&h=500&fit=crop'
            }
        };

        function switchImage(cardNum, type) {
            const img = document.getElementById(`img${cardNum}`);
            const buttons = img.closest('.card-image-section').querySelectorAll('.toggle-btn');

            img.src = vehicleImages[cardNum][type];
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>

</body>

</html>