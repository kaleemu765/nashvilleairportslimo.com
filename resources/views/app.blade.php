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
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />

    {{-- Preload hero images with higher priority on mobile --}}
    <link rel="preload" href="{{ asset('img/web-logo.svg') }}" as="image" type="image/svg+xml" fetchpriority="high" />

    @stack('preloads')

    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    {{-- Mobile-optimized critical CSS: hide desktop nav, optimize mobile header --}}
    <style>
        @media(max-width:991px) {
            .navbar-collapse {
                display: none !important
            }

            .sticky-logo-wrapper {
                margin-top: 0 !important
            }

            .mob-header {
                height: auto !important
            }
        }

        @media(max-width:520px) {
            .carousel-item {
                height: 100vh !important
            }

            .carousel-caption {
                padding: 15px !important
            }

            .slider-text-1 {
                font-size: 18px !important;
                line-height: 24px !important;
                margin-bottom: 15px !important
            }

            .slider-text-p {
                font-size: 14px !important;
                line-height: 20px !important
            }

            .btn-hover {
                width: 180px !important;
                height: 45px !important;
                font-size: 16px !important
            }
        }
    </style>

    {{-- Inline minimal Bootstrap grid CSS for hero section --}}
    <style>
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto
        }

        @media(min-width:576px) {
            .container {
                max-width: 540px
            }
        }

        @media(min-width:768px) {
            .container {
                max-width: 720px
            }
        }

        @media(min-width:992px) {
            .container {
                max-width: 960px
            }
        }

        @media(min-width:1200px) {
            .container {
                max-width: 1140px
            }
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px
        }

        .col-md-6 {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px
        }

        @media(min-width:768px) {
            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%
            }
        }

        .order-1 {
            order: 1
        }

        .order-2 {
            order: 2
        }

        @media(min-width:768px) {
            .order-md-1 {
                order: 1
            }

            .order-md-2 {
                order: 2
            }
        }

        .mt-50 {
            margin-top: 50px
        }

        .mb-50 {
            margin-bottom: 50px
        }
    </style>

    @livewireStyles

    {{-- Inline critical CSS: Bootstrap resets + above-the-fold site styles (preloader, header, hero) --}}
    <style>
        *,
        ::after,
        ::before {
            box-sizing: border-box
        }

        body {
            margin: 0
        }

        img {
            vertical-align: middle
        }

        .carousel {
            position: relative
        }

        .carousel-inner {
            position: relative;
            width: 100%;
            overflow: hidden
        }

        .d-flex {
            display: flex !important
        }

        .d-block {
            display: block !important
        }

        .flex-column {
            flex-direction: column !important
        }

        .justify-content-center {
            justify-content: center !important
        }

        .align-items-center {
            align-items: center !important
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .align-items-md-stretch {
                align-items: stretch !important
            }
        }

        /* Custom Tablet-only Stretch */
        @media (min-width: 768px) and (max-width: 991px) {
            /* .stretch-tablet {
                align-items: stretch !important;
            }
            .img-stretch-tablet {
                height: 100% !important;
                object-fit: cover !important;
            } */
        }

        .h-100 {
            height: 100% !important
        }

        .w-100 {
            width: 100% !important
        }

        .text-center {
            text-align: center !important
        }

        .text-white {
            color: #fff !important
        }

        .object-fit-cover {
            object-fit: cover !important
        }

        .position-static {
            position: static !important
        }

        .position-relative {
            position: relative !important
        }

        .lead {
            font-size: 1.25rem;
            font-weight: 300
        }

        .collapse:not(.show) {
            display: none
        }

        .carousel-item {
            display: none
        }

        .carousel-item.active,
        .carousel-item-next,
        .carousel-item-prev {
            display: block
        }

        @media(min-width:992px) {
            .d-lg-none {
                display: none !important
            }
        }

        #header,
        #search,
        .dropdown .dropdown-menu .dropdown-submenu>a,
        .dropdown-submenu,
        .dropdown.dropdown-submenu>a,
        .img-fixed-bottom,
        .team-details,
        .widget_search form,
        a.read-more {
            position: relative
        }

        #bro_reservation,
        #bro_reservation-container #bro_reservation,
        #dl-menu,
        #m_search,
        #preloader.hidden,
        .accordion .title a::after,
        .accordion.careers .title::before,
        [wire\:loading] .pt-bkg01,
        [wire\:loading] .pt-bkg02,
        [wire\:loading] .pt-bkg03,
        [wire\:loading] .pt-bkg04,
        [wire\:loading] .pt-bkg05,
        [wire\:loading] .pt-bkg06,
        [wire\:loading] .pt-bkg07,
        [wire\:loading] .pt-bkg08,
        [wire\:loading] .pt-bkg09,
        [wire\:loading] .pt-bkg10,
        [wire\:loading] .pt-bkg11,
        [wire\:loading] .pt-bkg12 {
            display: none
        }

        .col-md-12 .custom-heading02:only-child,
        .copyright-container .row,
        .fa-ul.large-icons li:last-child,
        .header-style01 #top-bar-wrapper .row,
        .header-style02 #top-bar-wrapper .row,
        .header-style03 .logo-info-container .row,
        .main-nav .row,
        .mb-0,
        .page-content.column-img-bkg .row,
        .page-title-style01 .row,
        .page-title-style02 .row,
        .pi-latest-posts li:last-child,
        .pi-latest-posts03 li:last-child,
        .team-list li:last-child,
        [class^=row] [class^=row]:last-child {
            margin-bottom: 0
        }

        .header-wrapper {
            width: 100%;
            background: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, .2);
            -webkit-box-shadow: 0 0 5px rgba(0, 0, 0, .2);
            -moz-box-shadow: 0 0 5px rgba(0, 0, 0, .2);
            position: fixed;
            top: 0;
            z-index: 1000
        }

        .header-wrapper.header-transparent {
            background: 0 0;
            box-shadow: none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            margin-top: -15px
        }

        .header-wrapper.header-transparent02 {
            background-color: #fff;
            box-shadow: none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none
        }

        .header-wrapper.header-transparent.solid-color,
        .header-wrapper.header-transparent02.solid-color {
            height: 145px;
            margin-top: 0;
            background-color: #000;
            box-shadow: 0 0 5px rgba(0, 0, 0, .2);
            -webkit-box-shadow: 0 0 5px rgba(0, 0, 0, .2);
            -moz-box-shadow: 0 0 5px rgba(0, 0, 0, .2)
        }

        .header-wrapper.header-transparent.solid-color .header-style01 .main-nav {
            background: #fff;
            border: none;
            box-shadow: none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none
        }

        #header {
            z-index: 1000
        }

        .header-style01 .navbar-default .navbar-nav>li>a:hover,
        .nav>li.current-menu-item>a {
            border-bottom: 3px solid
        }

        .header-style01 #quick-links,
        .header-style02 #quick-links,
        .header-style03 #quick-links {
            padding-top: 8px
        }

        .header-style01 #quick-links li,
        .header-style02 #quick-links li,
        .header-style03 #quick-links li {
            list-style: none;
            float: left;
            padding-right: 30px;
            padding-bottom: 0
        }

        .blog-posts .pagination li.active a,
        .blog-posts .pagination li:hover a,
        .breadcrumb li a,
        .footer-dark .footer-widget-container .text-big,
        .footer-dark .footer-widget-container .widget .title h3,
        .footer-social-icons li a:hover,
        .header-style01 #quick-links li a,
        .header-style01 #quick-links li span,
        .header-wrapper.dark .dropdown-menu>li>a:hover,
        .header-wrapper.dark .navbar-default .navbar-nav>li>a,
        .page-content.dark h1,
        .page-content.dark h2,
        .page-content.dark h3,
        .page-content.dark h4,
        .page-content.dark h5,
        .page-content.dark h6,
        .tabs li.active a,
        [class^=col-].custom-bkg.dark h1,
        [class^=col-].custom-bkg.dark h2,
        [class^=col-].custom-bkg.dark h3,
        [class^=col-].custom-bkg.dark h4,
        [class^=col-].custom-bkg.dark h5,
        [class^=col-].custom-bkg.dark h6 {
            color: #fff
        }

        .header-style01 #top-bar-wrapper {
            padding: 20px 0 0;
            width: 100%
        }

        .header-style02 #top-bar-wrapper.dark,
        .header-wrapper.dark {
            background-color: #333
        }

        #top-bar-wrapper.dark .wpml-languages a.active i,
        .header-style02 #top-bar-wrapper.dark #quick-links li a,
        .header-style02 #top-bar-wrapper.dark #quick-links li span,
        .header-wrapper.dark #quick-links li a,
        .header-wrapper.dark #quick-links li span,
        .header-wrapper.dark .wpml-languages a.active i {
            color: #ccc
        }

        .header-wrapper.dark #top-bar-wrapper {
            background-color: #222
        }

        .header-wrapper.dark .dropdown-menu,
        .header-wrapper.dark .wpml-lang-dropdown,
        .header-wrapper.dark .wpml-languages a.active {
            background-color: #333;
            border: 1px solid #444
        }

        .header-wrapper.dark .main-nav {
            box-shadow: none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none
        }

        .header-wrapper.dark .dropdown-menu>li>a {
            color: #888;
            border-bottom: 1px dotted #444
        }

        .header-wrapper.dark .dropdown .dropdown-menu .dropdown-submenu>a:after {
            border-left: 5px solid #888
        }

        .header-wrapper.dark .dropdown .dropdown-menu .dropdown-submenu>a:hover:after {
            border-left: 5px solid #fff
        }

        .header-wrapper.dark #m_search {
            background: #333;
            border: 1px solid #444;
            color: #ccc
        }

        .header-wrapper.dark .header-style03 .main-nav {
            border-top: 1px solid #444
        }

        .header-style01+.master-slider {
            margin-top: -185px !important
        }

        .news-carousel-container .owl-item h4,
        .slider-text-p-1 {
            margin-bottom: 5px
        }

        .home-age-main-slider .carousel-inner .carousel-item .carousel-caption {
            bottom: 42%
        }

        .h1-h,
        .home-age-main-slider .carousel-inner .carousel-item .carousel-caption h5 {
            margin: 0 0 25px;
            padding: 0;
            font-size: 68px;
            line-height: 70px;
            color: #fff
        }

        .home-age-main-slider .carousel-inner .carousel-item .carousel-caption p {
            margin: 0;
            padding: 0 0 15px;
            font-size: 26px;
            line-height: 25px;
            color: #fff
        }

        .logo-border-1 {
            border: 1px solid #000 !important;
            border-radius: 100% !important;
            background-color: #000 !important;
            margin-right: 30px;
            margin-top: 10px;
            padding-bottom: 10px;
            padding-left: 20px;
            padding-right: 20px
        }

        .logo-border {
            margin-top: 30px;
            margin-right: 20px
        }

        .slider-text-1 {
            font-size: 30px;
            font-weight: 600
        }

        .slider-text-p,
        .slider-text-p-1 {
            font-size: 17px;
            color: #fff
        }

        .btn-hover:hover::before,
        .btn-hover:hover,
        .scrolling-text-container:hover .scrolling-text-inner>div {
            animation-play-state: paused
        }

        .btn-hover,
        .feature-card,
        .fifa-badge,
        .fifa-description,
        .fifa-feature-item,
        .fifa-header,
        .fleet-features-title,
        .fleet-final-cta {
            text-align: center
        }

        .btn-hover {
            width: 250px;
            height: 60px;
            font-size: 22px;
            font-weight: 700;
            color: #fff !important;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            margin: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            transition: .4s ease-in-out;
            text-shadow: 1px 1px 2px rgba(232, 180, 111, .6)
        }

        .btn-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 300%;
            height: 100%;
            background-image: linear-gradient(to right, #eaeaea, #d4a05a, #eaeaea, #d4a05a, #eaeaea);
            animation: 1s ease-in-out infinite alternate gradientBounce;
            z-index: 0;
            pointer-events: none
        }

        .btn-hover span {
            position: relative;
            z-index: 1
        }

        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #000;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity .2s ease-out, visibility .2s ease-out
        }

        .loader-content {
            position: relative;
            width: 200px;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center
        }

        .loader-logo {
            max-width: 100px;
            max-height: 100px;
            animation: preloaderPulse 2.5s infinite ease-in-out;
            z-index: 10
        }

        .loader-circle {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 1px solid transparent;
            border-top-color: #e8b46f;
            border-radius: 50%;
            animation: spin 1.5s linear infinite
        }

        .loader-circle:before {
            content: "";
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border: 1px solid transparent;
            border-top-color: rgba(232, 180, 111, .5);
            border-radius: 50%;
            animation: spin 3s linear infinite reverse
        }

        .loader-circle:after {
            content: "";
            position: absolute;
            top: 30px;
            left: 30px;
            right: 30px;
            bottom: 30px;
            border: 1px solid transparent;
            border-top-color: rgba(232, 180, 111, .3);
            border-radius: 50%;
            animation: spin 2s linear infinite
        }

        body.loaded #preloader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .7);
            z-index: 1
        }

        .carousel-caption {
            z-index: 2
        }

        @keyframes gradientBounce {
            0% {
                transform: translateX(0)
            }

            100% {
                transform: translateX(-66.67%)
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        @keyframes preloaderPulse {
            0% {
                transform: scale(.95);
                opacity: .85
            }

            50% {
                transform: scale(1.05);
                opacity: 1
            }

            100% {
                transform: scale(.95);
                opacity: .85
            }
        }

        body {
            margin: 0;
            font-size: 13px;
            color: #777;
            background-color: #fff
        }

        .header-number-a {
            font-size: 35px !important;
            font-weight: 600 !important
        }

        @media(max-width:920px) {
            .slider-text {
                font-size: 50px !important;
                line-height: 50px !important;
                margin-bottom: 10px !important
            }
        }

        @media(max-width:660px) {
            .slider-text {
                font-size: 45px !important;
                line-height: 50px !important
            }
        }

        @media(max-width:920px) {
            .slider-text-1 {
                font-size: 20px !important;
                line-height: 40px !important;
                margin-bottom: 10px !important
            }
        }

        @media(max-width:430px) {
            .slider-text-1 {
                font-size: 14px !important;
                line-height: 15px !important
            }

            .header-number-a {
                font-size: 35px !important;
                font-weight: 600 !important
            }

            .slider-text-p {
                font-size: 10px !important;
                line-height: 15px
            }

            .slider-text {
                font-size: 25px !important;
                line-height: 20px !important;
                font-weight: 500 !important
            }

            .slider-text-p-1 {
                font-size: 10px !important;
                line-height: 15px !important
            }
        }

        @media(min-width:993px) and (max-width:1200px) {
            .btn-hover {
                width: 230px;
                height: 50px;
                font-size: 20px
            }
        }

        @media(min-width:768px) and (max-width:991px) {
            .btn-hover {
                width: 218px;
                height: 45px;
                font-size: 18px
            }
        }

        @media(min-width:425px) and (max-width:767px) {
            .btn-hover {
                width: 200px;
                height: 37px;
                font-size: 15px
            }
        }

        @media(min-width:375px) and (max-width:424px) {
            .btn-hover {
                width: 170px;
                height: 34px;
                font-size: 14px
            }
        }

        @media(min-width:320px) and (max-width:374px) {
            .btn-hover {
                width: 150px;
                height: 30px;
                font-size: 14px
            }
        }

        @media(max-width:500px) {

            .header-wrapper.header-transparent.solid-color,
            .header-wrapper.header-transparent02.solid-color {
                height: 0 !important
            }

            .locations-section .location-card ul li {
                z-index: 3;
                position: relative
            }
        }

        /* Banner Background Classes */
        .pt-bkg-airport {
            background-image: url('/img/services-banners/airport-transportation.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-bachelor {
            background-image: url('/img/services-banners/bachelor-parties.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-chauffeur {
            background-image: url('/img/services-banners/chauffeur-service.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-corporate {
            background-image: url('/img/services-banners/corporate-transportation.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-funeral {
            background-image: url('/img/services-banners/funeral-transportation.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-hotel {
            background-image: url('/img/services-banners/hotel-transportation.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-hourly {
            background-image: url('/img/services-banners/hourly-limo.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-prom {
            background-image: url('/img/services-banners/prom-limo.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-shuttle {
            background-image: url('/img/services-banners/shuttle-services.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-special {
            background-image: url('/img/services-banners/special-occasion.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-sports {
            background-image: url('/img/services-banners/sports-events.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-tours {
            background-image: url('/img/services-banners/tours-sightseeing.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .pt-bkg-wedding {
            background-image: url('/img/services-banners/wedding-limo.webp');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }
    </style>

    {{-- Google Fonts: non-blocking --}}
    <link rel="preload"
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700&display=swap" as="style"
        onload="this.onload=null;this.rel='stylesheet'" crossorigin />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700&display=swap"
            rel="stylesheet" />
    </noscript>

    {{-- Bootstrap CSS: non-blocking (preloader hides FOUC while it downloads) --}}
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style"
        onload="this.onload=null;this.rel='stylesheet'"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <noscript>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
            crossorigin="anonymous" />
    </noscript>

    {{-- style.min.css: non-blocking — critical CSS inlined above covers above-the-fold; preloader hides FOUC --}}
    <link rel="preload" href="{{ asset('css/style.min.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'" />
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/style.min.css') }}" />
    </noscript>

    {{-- Deferred: icons and theme colours not needed for above-the-fold render --}}
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        as="style" onload="this.onload=null;this.rel='stylesheet'" crossorigin />
    <noscript>
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    </noscript>

    <link rel="preload" href="{{ asset('css/color-default.min.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'" />
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/color-default.min.css') }}" />
    </noscript>

    <style>
        /* NProgress bar – inlined to avoid a render-blocking request */
        #nprogress {
            pointer-events: none
        }

        #nprogress .bar {
            background: linear-gradient(45deg, #b69148, #e8b470) !important;
            position: fixed;
            z-index: 1031;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px
        }

        #nprogress .peg {
            display: block;
            position: absolute;
            right: 0;
            width: 100px;
            height: 100%;
            box-shadow: 0 0 10px #b69148, 0 0 5px #b69148;
            opacity: 1;
            transform: rotate(3deg) translate(0, -4px)
        }

        #nprogress .spinner {
            display: block;
            position: fixed;
            z-index: 1031;
            top: 15px;
            right: 15px
        }

        #nprogress .spinner-icon {
            width: 18px;
            height: 18px;
            box-sizing: border-box;
            border: 2px solid transparent;
            border-top-color: #b69148;
            border-left-color: #b69148;
            border-radius: 50%;
            animation: nprogress-spinner .4s linear infinite
        }

        .nprogress-custom-parent {
            overflow: hidden;
            position: relative
        }

        .nprogress-custom-parent #nprogress .bar,
        .nprogress-custom-parent #nprogress .spinner {
            position: absolute
        }

        @keyframes nprogress-spinner {
            0% {
                transform: rotate(0)
            }

            100% {
                transform: rotate(360deg)
            }
        }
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

    {{-- Defer Livewire to avoid blocking FCP/LCP --}}
    <script>
        // Mobile optimization: defer Livewire until after LCP
        window.deferLivewire = true;
        if ('connection' in navigator && navigator.connection.effectiveType === '4g') {
            window.deferLivewire = false; // Fast connection, load normally
        }
    </script>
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
    <script src="{{ asset('js/include.js') }}"></script>

    <script>
        // Load scripts after LCP for mobile
        (function () {
            const isMobile = window.innerWidth <= 768;
            const loadScripts = function () {
                const scripts = [
                    { src: '{{ asset('js/ nprogress.js') }}', defer: true },
                    {
                        src: '{{ asset('js/custom.js')
        }}', defer: true
                    },
                    { src: '{{ asset('js / include.js') }}', defer: true }
                ];
                scripts.forEach(function (config) {
                    const script = document.createElement('script');
                    script.src = config.src;
                    script.defer = config.defer;
                    document.body.appendChild(script);
                });
            };

            if (isMobile) {
                // On mobile: wait for LCP or 2s max
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(loadScripts, { timeout: 2000 });
                } else {
                    setTimeout(loadScripts, 1500);
                }
            } else {
                // Desktop: load immediately
                loadScripts();
            }
        })();
    </script>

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
                },
                16: {
                    ext: '/img/our-fleet/party-bus.webp',
                    int: '/img/our-fleet/party-bus-int.webp'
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