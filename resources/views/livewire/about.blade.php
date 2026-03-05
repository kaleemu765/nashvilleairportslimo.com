<div>
    <div class="page-title-style01 page-title-negative-top pt-bkg08">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>About Us</h1>

                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">

                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow">About Us</a>
                            </li>
                        </ul><!-- .breadcrumb end -->
                    </div><!-- .breadcrumb-container end -->
                </div><!-- .col-md-12 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content mb-50 pb-50 pt-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>about us</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        At Nashville Airports Limo, we pride ourselves on more than just transportation; we provide a
                        refined, secure, and highly reliable travel experience tailored to your unique schedule. Based
                        in the heart of Nashville, Tennessee, our company was founded on a simple principle: every
                        passenger deserves a journey marked by professional excellence and absolute comfort.
                    </p>


                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/about/about-us.webp') }}" width="660" height="283"
                        alt="About Nashville Airports Limo" loading="lazy" class="img-fluid" />
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>


    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <h2 class="counter">1500+</h2>
                <p>Luxury Rides Delivered</p>
            </div>
            <div class="stat-item">
                <h2 class="counter">98%</h2>
                <p>Customer Satisfaction</p>
            </div>
            <div class="stat-item">
                <h2 class="counter">10+</h2>
                <p>Years of Excellence</p>
            </div>
            <div class="stat-item">
                <h2 class="counter">30+</h2>
                <p>Fleet Size</p>
            </div>
        </div>
    </section>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">

                <div class="col-md-6 ser-marg">
                    <img src="{{ asset('img/about/who-we-are.webp') }}" width="660" height="257"
                        alt="Who We Are at Nashville Airports Limo" loading="lazy" class="img-fluid">
                </div>
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>Who We Are</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        We are a dedicated team of elite chauffeurs, logistics experts, and support professionals
                        committed to providing premier 5-star ground transportation across Nashville and the surrounding
                        Middle Tennessee areas. With extensive expertise in airport logistics, executive travel, and
                        luxury event transportation, Nashville Airports Limo has earned a reputation for reliability
                        among business leaders, tourists, and local residents alike.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content pb-50 pt-50">
        <div class="container">
            <div class="row">
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>What We Do</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        Our specialty lies in providing seamless, on-time airport transfers to and from Nashville
                        International Airport (BNA) and other regional private aviation hubs. Our diverse range of
                        services also includes executive point-to-point transfers, flexible hourly rentals, group
                        transportation solutions, and elegant wedding carriage. Our modern, high-end fleet—featuring
                        luxury sedans, spacious SUVs, and premium vans—is meticulously maintained to ensure the highest
                        standards of safety and luxury for every client.
                    </p>


                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/about/what-we-do.webp') }}" width="660" height="279"
                        alt="What We Do at Nashville Airports Limo" loading="lazy" class="img-fluid" />
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content pt-50 pb-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('img/about/why-choose-us.webp') }}" width="660" height="420"
                        alt="Why Choose Nashville Airports Limo" loading="lazy" class="img-fluid">
                </div>
                <div class="col-md-6 col-md-offset-2 custom-col-padding-both">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h3>Why Choose Us</h3>
                    </div>
                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>On-time guarantee backed by real-time flight tracking and dispatch</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Courteous, uniformed chauffeurs with clean driving records</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>24/7 customer service and flexible booking options</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Competitive pricing with no hidden fees</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Safety-first policies including vehicle sanitization after every trip</p>
                            </div>
                        </li>
                    </ul>
                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content pb-50 pt-50">
        <div class="container">
            <div class="row">
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>Our Mission</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        To set the standard for luxury airport transportation in Nashville by combining professionalism,
                        punctuality, and personalized service. Whether you're heading to the airport or celebrating a
                        milestone, we make every ride memorable.
                    </p>


                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/about/our-mission.webp') }}" width="660" height="213"
                        alt="Our Mission at Nashville Airports Limo" loading="lazy" class="img-fluid" />
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">

                <div class="col-md-6 ser-marg">
                    <img src="{{ asset('img/about/join-the-many-travelers-who-rely-on-nashville-airports-limo.webp') }}"
                        width="660" height="261" alt="Travelers who rely on Nashville Airports Limo" loading="lazy"
                        class="img-fluid">
                </div>
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>Join the Many Travelers Who Rely on Nashville Airports Limo</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        From supporting corporate executives to providing elegant solutions for bridal parties and
                        international visitors, we have earned the trust of thousands who value punctuality and
                        sophistication. At Nashville Airports Limo, we don't just move you from point A to point B—we
                        elevate the way you travel.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <livewire:components.cta-section />

</div>
