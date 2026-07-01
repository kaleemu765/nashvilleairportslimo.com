@push('preloads')
    <link rel="preload" href="{{ asset('img/slider/mobile-banner.webp') }}" as="image" type="image/webp"
        media="(max-width: 520px)" fetchpriority="high" imagesrcset="{{ asset('img/slider/mobile-banner.webp') }} 520w"
        imagesizes="100vw" />
    <link rel="preload" href="{{ asset('img/slider/banner.webp') }}" as="image" type="image/webp" media="(min-width: 521px)"
        fetchpriority="high" />
@endpush

@php
    $heroDesktopImage = asset('img/slider/banner.webp');
    $heroMobileImagePath = public_path('img/slider/mobile-banner.webp');
    $heroMobileImage = file_exists($heroMobileImagePath) ? asset('img/slider/mobile-banner.webp') : $heroDesktopImage;
@endphp

<div>

    @verbatim
            <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "FAQPage",
          "mainEntity": [
            {
              "@type": "Question",
              "name": "What areas do you serve in Nashville?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "We provide limo, chauffeur, and executive car services throughout Nashville, TN, including the airport, downtown, Midtown, Music Row, Opryland, and surrounding areas."
              }
            },
            {
              "@type": "Question",
              "name": "Are your limo services available 24/7?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes! Our limo and chauffeur services in Nashville are available 24 hours a day, 7 days a week, including holidays."
              }
            },
            {
              "@type": "Question",
              "name": "How do I book a luxury car or limo service?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "You can easily book online through our website, call our reservation team, or request a quote directly for your preferred date and vehicle."
              }
            },
            {
              "@type": "Question",
              "name": "What types of vehicles do you offer?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "We offer a range of premium vehicles, including luxury sedans, SUVs, stretch limousines, and executive cars to fit any occasion or group size."
              }
            },
            {
              "@type": "Question",
              "name": "Do you provide chauffeur services for corporate events?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, our professional chauffeur services are ideal for corporate events, business travel, airport transfers, and VIP transportation."
              }
            }
          ]
        }
        </script>
    @endverbatim
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- First Slide -->
            <div class="carousel-item active" style="height: 100vh">
                <!-- Overlay -->
                <div class="overlay"></div>
                <picture>
                    <source media="(max-width: 520px)" srcset="{{ $heroMobileImage }}" width="520" height="924">
                    <img src="{{ $heroDesktopImage }}" fetchpriority="high" class="d-block object-fit-cover w-100"
                        alt="Airport Transfers Made Easy With Nashville Airports Limo" width="1655" height="899"
                        style="height: 100vh" />
                </picture>
                <div
                    class="text-center carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                    <h1 class="text-white mb-45 slider-text-1">
                        Nashville’s Top Rated Limo & Chauffeur Service
                    </h1> 
                    
                    <p class="text-white mb-45 slider-text" style="
                            font-weight: 700;
                            text-shadow: 2px 2px 5px #000;
                        ">
                        <a style="font-size: 50px;" class="header-number-a"
                            href="tel:{{ config('site.contact_number_tel') }}">{{ config('site.contact_number')
                            }}</a>
                    </p>
                    <p class="text-white">Nashville Airport Limo: Nashville’s Leading Luxury Car & Limo Service</p>
                    <p class="lead slider-text-p" style="font-weight: 500 !important">
                        At Nashville Airport Limo, we provide premium transportation tailored for comfort, reliability,
                        and style. Whether you’re heading to the airport, attending a corporate event, exploring
                        downtown Nashville, or need a professional chauffeur on call, we’re here 24/7 with excellence
                        you can trust.
                    </p>
                    <div class="slider-btn d-flex justify-content-center">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn-hover color-1"
                            style="color: #fff !important">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content mt-50 mb-50">
        <div class="container">
            <div class="row">
                <!-- About Us Section -->
                <div class="col-md-6 order-2 order-md-1">
                    <div class="custom-heading" style="margin-top: 20px">
                        <h2>
                            Nashville Airports Limo | Your Premier Choice for Nashville Executive & Airport Transfers
                        </h2>
                    </div>

                    <p class="sub-p-font-size1">
                        At Nashville Airports Limo, we specialize in providing superior, punctual, and
                        <a wire:navigate style="color: #8b6914" href="{{ route('our-fleet') }}"><b>luxury ground
                                transportation</b></a>
                        tailored to your precise needs. Whether you are arriving at BNA, attending a high-profile
                        corporate event, or celebrating a special milestone, we ensure your journey is seamless and
                        sophisticated. With a modern fleet and professional chauffeurs, we are the leading provider of
                        dependable limo services throughout the Nashville region.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('about-us') }}" class="btn btn-bin btn-yellow me-2">
                            <span aria-hidden="true"> Read More </span>
                            <span class="visually-hidden">Read More About Nashville Airports Limo</span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                    </div>
                </div>
                <!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 order-1 order-md-2 zoomIn" data-animate="zoomIn" style="opacity: 1">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ asset('img/about/about-us-320.webp') }} 320w,
                                    {{ asset('img/about/about-us-388.webp') }} 388w" sizes="100vw">
                        <img src="{{ asset('img/about/about-us-660.webp') }}"
                            srcset="{{ asset('img/about/about-us-660.webp') }} 660w" sizes="50vw"
                            alt="Nashville Airports Limo | Nashville’s Premier Airport & Executive Transportation Service"
                            loading="lazy" decoding="async" width="660" height="283" class="img-fluid"
                            style="width: 100%; height: auto" />
                    </picture>
                </div>
                <!-- .col-md-6 end -->
            </div>
            <!-- .row end -->
        </div>
        <!-- .container end -->
    </div>

    <section class="sez-why-choose-us">
        <div class="container">
            <!-- Section Header -->
            <div class="row">
                <div class="col-12">
                    <div class="mb-5 text-center">
                        <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                            <h2 style="font-size: 30px; color: white">
                                Why Choose Our Nashville Limo & Chauffeur Services?
                            </h2>
                            <p style="color: white">
                                Our chauffeurs are extensively trained, punctual, and committed to delivering an
                                exceptional travel experience from start to finish. We proudly serve Nashville
                                International Airport (BNA), private aviation terminals, and all Greater Nashville
                                neighborhoods with meticulous attention to every detail.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Card 1 -->
                <div class="col-lg-3 col-md-6 mb-2">
                    <div class="feature-card">
                        <div class="icon-container"><img src="{{ asset('img/why-choose-icons/premium-fleet.webp') }}"
                                alt="Premium Fleet" width="70" height="70" loading="lazy"></div>
                        <h3>Top-Rated Limo Service in Nashville, TN</h3>
                        <p>We are recognized as one of Nashville’s most trusted limo services, with a reputation built
                            on punctuality, professionalism, and five-star customer experiences.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-3 col-md-6 mb-2">
                    <div class="feature-card">
                        <div class="icon-container"><img
                                src="{{ asset('img/why-choose-icons/professional-drivers.webp') }}"
                                alt="Professional Drivers" width="70" height="70" loading="lazy"></div>
                        <h3>Professional Chauffeur Service: Ride in Style</h3>
                        <p>Our expert chauffeurs are well-trained, courteous, and committed to your safety. Whether it’s
                            a business meeting or a night out, enjoy a seamless ride with dedicated service.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-3 col-md-6 mb-2">
                    <div class="feature-card">
                        <div class="icon-container"><img src="{{ asset('img/why-choose-icons/247-availability.webp') }}"
                                alt="Safety First" width="60" height="70" loading="lazy"></div>
                        <h3>24/7 Availability: Always at Your Service</h3>
                        <p>Need a ride at 3 AM or on a holiday? We’re available around the clock, delivering premium
                            limo transportation whenever and wherever you need it.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-lg-3 col-md-6 mb-2">
                    <div class="feature-card">
                        <div class="icon-container"><img
                                src="{{ asset('img/why-choose-icons/executive-premium.webp') }}"
                                alt="Executive & Premium Car Services" width="60" height="70" loading="lazy"></div>
                        <h3>Executive & Premium Car Services</h3>
                        <p>Arrive in sophistication with our executive car options. Ideal for business travelers,
                            corporate VIPs, and those seeking a refined travel experience.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-120 pt-120">
        <div class="container">
            <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                <h2 style="font-size: 40px; margin-bottom: 7px !important">
                    Our Services
                </h2>
                <p style="text-transform: none">
                    At <b>Nashville Airports Limo</b>, we are experts in luxury ground transportation throughout the
                    Tennessee region. From executive travel and corporate events to seamless airport transfers, our team
                    is dedicated to providing a refined and stress-free experience. We proudly serve Nashville,
                    Franklin, Brentwood, Murfreesboro, Hendersonville, and the surrounding communities, offering bespoke
                    transportation solutions designed for your lifestyle.
                </p>
            </div>
            <div class="row pb-50">
                <div class="col-lg-4 col-md-6 col-sm-12 mb-20">
                    <div class="service-feature-box">
                        <div class="service-media">
                            <img src="{{
    asset(
        'img/services/airport-transportation-414.webp'
    )
                                }}" srcset="{{
    asset(
        'img/services/airport-transportation-220.webp'
    )
                                }} 220w,
                                {{
    asset(
        'img/services/airport-transportation-300.webp'
    )
                                }} 300w,
                                {{
    asset(
        'img/services/airport-transportation-414.webp'
    )
                                }} 414w" sizes="(max-width: 767px) 100vw, (max-width: 991px) 50vw, 33vw" width="414"
                                height="248" decoding="async" wire:loading.remove alt="Airport Transfer"
                                loading="lazy" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h3>Airport Transportation</h3>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                Travel with peace of mind using our premium <b>Nashville airport transportation</b>. We
                                specialize in seamless transfers to and from Nashville International Airport (BNA) and
                                regional private aviation hubs. Our professional chauffeurs maintain a constant vigil on
                                flight schedules, ensuring they are on-site and ready to assist you the moment you land,
                                regardless of any arrival adjustments.
                            </p>
                            <p class="sub-p-font-size1">
                                We pride ourselves on offering a fleet that balances luxury with functionality. Whether
                                you are arriving for a key business engagement or a restful stay in the Music City, our
                                dedicated team ensures your first and last impressions of Nashville are characterized by
                                elegance and punctuality.
                            </p>
                            <br />
                            <div class="d-flex gap-2 mt-20">
                                <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin">
                                    <span> Book Now </span>
                                </a>
                                <a wire:navigate href="{{ route('airport-transportation') }}"
                                    class="btn btn-bin-transparent">
                                    <span style="color: #8b6914"> Read More </span>
                                </a>
                            </div>
                        </div>
                        <!-- .service-body end -->
                    </div>
                    <!-- .service-feature-box-end -->
                </div>
                <!-- .col-md-6 end -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-20">
                    <div class="service-feature-box">
                        <div class="service-media">
                            <img src="{{
    asset(
        'img/services/corporate-transportation-414.webp'
    )
                                }}" srcset="{{
    asset(
        'img/services/corporate-transportation-220.webp'
    )
                                }} 220w,
                                {{
    asset(
        'img/services/corporate-transportation-300.webp'
    )
                                }} 300w,
                                {{
    asset(
        'img/services/corporate-transportation-414.webp'
    )
                                }} 414w" sizes="(max-width: 767px) 100vw, (max-width: 991px) 50vw, 33vw" width="414"
                                height="248" decoding="async" wire:loading.remove alt="corporate transportation"
                                loading="lazy" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h3>Corporate transportation</h3>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                For those who require the ultimate in flexibility, our <b>hourly chauffeur services</b>
                                in Nashville, Franklin, and Brentwood are the perfect solution. This service is designed
                                for travelers with dynamic schedules, multi-stop itineraries, or those who simply prefer
                                the luxury of a dedicated driver standing by.
                            </p>

                            <p class="sub-p-font-size1">
                                From executive meetings to tailored city tours, our team adapts to your evolving plans
                                with ease. Enjoy the freedom of a private vehicle at your disposal, allowing you to
                                navigate the Middle Tennessee region at your own pace while maintaining a professional
                                and comfortable environment.
                            </p>
                            <br />
                            <div class="d-flex gap-2 mt-20">
                                <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin">
                                    <span> Book Now </span>
                                </a>
                                <a wire:navigate href="{{ route('corporate-transportation') }}"
                                    class="btn btn-bin-transparent">
                                    <span style="color: #8b6914"> Read More </span>
                                </a>
                            </div>
                        </div>
                        <!-- .service-body end -->
                    </div>
                    <!-- .service-feature-box-end -->
                </div>
                <!-- .col-md-6 end -->

                <div class="col-lg-4 col-md-6 col-sm-12 mb-20">
                    <div class="service-feature-box">
                        <div class="service-media">
                            <img src="{{
    asset(
        'img/services/wedding-limo-414.webp'
    )
                                }}" srcset="{{
    asset(
        'img/services/wedding-limo-220.webp'
    )
                                }} 220w,
                                {{
    asset(
        'img/services/wedding-limo-300.webp'
    )
                                }} 300w,
                                {{
    asset(
        'img/services/wedding-limo-414.webp'
    )
                                }} 414w" sizes="(max-width: 767px) 100vw, (max-width: 991px) 50vw, 33vw" width="414"
                                height="248" decoding="async" wire:loading.remove alt="wedding limo" loading="lazy" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h3>Wedding limo</h3>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                Make your big day truly unforgettable with our <b>Nashville wedding limo</b> services.
                                We provide elegant transportation solutions tailored specifically to the needs of bridal
                                parties, groomsmen, and esteemed guests, ensuring every detail of your transport is
                                handled with sophistication and care.
                            </p>
                            <p class="sub-p-font-size1">
                                Our pristine fleet of luxury vehicles provides a stunning backdrop for your wedding
                                photography while delivering the comfort and reliability you need on such a significant
                                occasion. From the initial arrival to the final getaway, Nashville Airports Limo is
                                committed to making your celebration seamless and stylish.
                            </p>
                            <br />
                            <div class="d-flex gap-2 mt-20">
                                <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin">
                                    <span> Book Now </span>
                                </a>
                                <a wire:navigate href="{{ route('wedding-limo') }}" class="btn btn-bin-transparent">
                                    <span style="color: #8b6914"> Read More </span>
                                </a>
                            </div>
                        </div>
                        <!-- .service-body end -->
                    </div>
                    <!-- .service-feature-box-end -->
                </div>
                <!-- .col-md-6 end -->
            </div>
            <!-- .row end -->
            <div class="d-flex justify-content-center">
                <a wire:navigate href="{{ route('our-services') }}" class="btn btn-bin btn-yellow"
                    style="float: left; margin-left: 5px">
                    <span>
                        Explore More Services
                    </span>
                </a>
            </div>
        </div>
    </section>

    <section class="latest-news pt-50 pb-50" style="background-color: #1c1b19">
        <div class="container" style="display: flow-root">
            <div class="section-title">
                <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                    <h2 style="font-size: 30px; color: white">Our Fleet</h2>
                    <p style="color: white">Explore Our fleet</p>
                </div>
            </div>
            <!-- Latest post loop -->
            <div class="fleet-grid">
                <!-- Tesla Model S -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/hyundai-genesis.webp') }}" alt="Hyundai Genesis Exterior"
                            width="403" height="260" class="card-image" id="img1" loading="lazy">
                        <div class="card-label">Premium Sedan</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(1, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(1, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Hyundai Genesis</div>
                            </div>
                            <p class="card-description">
                                Passengers: 3 | Bags: 3 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- BMW i7 -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/lincoln-mkt.webp') }}" alt="Lincoln MKT Exterior" width="403"
                            height="260" class="card-image" id="img2" loading="lazy">
                        <div class="card-label">Premium Sedan</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(2, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(2, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Lincoln MKT</div>
                            </div>
                            <p class="card-description">
                                Passengers: 3 | Bags: 3 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- Mercedes-AMG C63 -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/cadillac-xts.webp') }}" alt="Cadillac XTS Exterior"
                            width="403" height="260" class="card-image" id="img3" loading="lazy">
                        <div class="card-label">Premium Sedan</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(3, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(3, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Cadillac XTS</div>
                            </div>
                            <p class="card-description">
                                Passengers: 3 | Bags: 3 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- Range Rover Velar -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/mercedes-s550.webp') }}" alt="Mercedes S550 Exterior"
                            width="403" height="260" class="card-image" id="img4" loading="lazy">
                        <div class="card-label">Premium Sedan</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(4, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(4, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Mercedes s550</div>
                            </div>
                            <p class="card-description">
                                Passengers: 3 | Bags: 3 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/chevrolet-suburban.webp') }}"
                            alt="Chevrolet Suburban Exterior" width="403" height="260" class="card-image" id="img5"
                            loading="lazy">
                        <div class="card-label">Luxury SUV</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(5, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(5, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Chevrolet Suburban</div>
                            </div>
                            <p class="card-description">
                                Passengers: 6 | Bags: 6 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/cadillac-escalade.webp') }}" alt="Cadillac Escalade Exterior"
                            width="403" height="260" class="card-image" id="img6" loading="lazy">
                        <div class="card-label">Luxury SUV</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(6, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(6, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Cadillac Escalade</div>
                            </div>
                            <p class="card-description">
                                Passengers: 6 | Bags: 6 | Luxury
                            </p>
                        </div>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-5">
                <a wire:navigate href="{{ route('our-fleet') }}" class="btn btn-bin btn-yellow"
                    style="float: left; margin-left: 5px">
                    <span>
                        Explore More Fleets
                    </span>
                </a>
            </div>
        </div>
    </section>

    <section class="why-choose-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Heading Column -->
                <div class="col-lg-6">
                    <div class="main-content">
                        <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                            <h2 style="font-size: 30px">Our Features</h2>
                            <p>
                                At Nashville Airports Limo, we are dedicated to providing more than just a ride; we
                                offer an elevated travel experience centered on luxury, punctuality, and exceptional
                                value. Our service features are meticulously crafted to exceed the expectations of our
                                clients in Nashville, Franklin, and throughout Tennessee. Discover what defines our
                                commitment to excellence:
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Cards Column -->
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <img src="{{
    asset(
        'img/features/luxury-vehicles.webp'
    )
                                        }}" alt="Luxury Vehicles" width="313" height="313" loading="lazy" />
                                </div>
                                <h3 class="feature-title">
                                    Luxury Vehicles for Transportation
                                </h3>
                                <p class="feature-description">
                                    Travel in style with our fleet of premium
                                    vehicles. From sleek executive sedans and
                                    spacious SUVs to elegant limousines and
                                    fully equipped party buses.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <img src="{{
    asset(
        'img/features/professional-chauffeurs.webp'
    )
                                        }}" alt="Professional Chauffeurs" width="313" height="313" loading="lazy" />
                                </div>
                                <h3 class="feature-title">
                                    Professional Chauffeurs
                                </h3>
                                <p class="feature-description">
                                    Our chauffeurs are not just drivers, they’re
                                    trained professionals committed to
                                    delivering a smooth, safe, and courteous
                                    experience.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <img src="{{
    asset(
        'img/features/on-time-arrival.webp'
    )
                                        }}" alt="On-Time Arrival" width="313" height="313" loading="lazy" />
                                </div>
                                <h3 class="feature-title">On-Time Arrival</h3>
                                <p class="feature-description">
                                    Time is valuable, and we don’t waste a
                                    second of yours. With real-time GPS tracking
                                    and advanced scheduling systems, we
                                    guarantee timely arrivals and departures.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <img src="{{
    asset(
        'img/features/affordable-rates.webp'
    )
                                        }}" alt="Affordable Rates" width="313" height="313" loading="lazy" />
                                </div>
                                <h3 class="feature-title">Affordable Rates</h3>
                                <p class="feature-description">
                                    We believe high-quality transportation
                                    shouldn’t come with a high price tag. Our
                                    services are competitively priced with
                                    clear, upfront quotes, no hidden fees or
                                    surge pricing.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="custom-heading02" style="font-size: 14px; margin-bottom: 30px">
                        <h2 style="font-size: 30px; margin-bottom: 0 !important;">Our Most Popular Services in Nashville
                        </h2>
                    </div>
                </div>
            </div>

            <div class="row pt-30">
                <div class="col-md-6">
                    <div class="service-media">
                        <img src="{{ asset('img/home/our-most-popular.webp') }}" width="660" height="420"
                            alt="Why Choose Nashville Airports Limo" loading="lazy" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>Executive Car Service Nashville</h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>24/7 Limo Service Nashville</h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>Premium Nashville Limo Service</h4>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>Limo Service Nashville, TN</h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>Chauffeur Service Nashville</h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg" style="color: white"></i>
                            </div>
                            <div class="li-content">
                                <h4>Top Rated Limo Service Nashville</h4>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <livewire:components.cta-section />

</div>