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
                        At ATL Airports Limo, we go beyond simply providing rides; we deliver a professional,
                        comfortable, and reliable transportation experience tailored to your schedule. Founded in
                        Atlanta, Georgia, our company was built on one core belief: that every traveler deserves more
                        than just a ride; they deserve excellence.
                    </p>


                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/pics/about-sec-page.webp') }}" wire:loading.remove alt="About Us"
                        class="img-fluid" />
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
                    <img src="{{ asset('img/pics/who-we-are.webp') }}" wire:loading.remove alt="Who We Are"
                        class="img-fluid">
                </div>
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>Who We Are</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        We are a team of highly trained chauffeurs, coordinators, and support staff committed to
                        delivering 5-star ground transportation throughout Atlanta and surrounding areas. With years of
                        experience in airport transportation, corporate travel, and luxury event services, ATL Airports
                        Limo has become a trusted name for business travelers, tourists, locals, and special event
                        organizers.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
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
                        We specialize in prompt airport pickups and drop-offs to and from Hartsfield-Jackson Atlanta
                        International Airport (ATL) and other regional airports. Our services also include
                        point-to-point transfers, hourly limo rentals, executive travel, group transport, and
                        wedding/event transportation. Our modern fleet includes luxury sedans, SUVs, limousines, and
                        vans each meticulously maintained for safety and comfort.
                    </p>


                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/pics/what-we-do.webp') }}" wire:loading.remove alt="What We Do"
                        class="img-fluid" />
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content pt-50 pb-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('img/pics/why-choose-us.webp') }}" wire:loading.remove alt="Why Choose Us"
                        class="img-fluid">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470;">
                                Call Now
                            </span>
                        </a>
                    </div>
                </div><!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn order-first order-md-1" data-animate="zoomIn"
                    style="opacity: 1;">
                    <img src="{{ asset('img/pics/our-mission.webp') }}" wire:loading.remove alt="Our Mission"
                        class="img-fluid" />
                </div><!-- .col-md-6 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5;">
        <div class="container">
            <div class="row">

                <div class="col-md-6 ser-marg">
                    <img src="{{ asset('img/pics/thousands-who-trust.webp') }}" wire:loading.remove
                        alt="Join Thousands Who Trust ATL Airports Limo" class="img-fluid">
                </div>
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px;">
                        <h2>Join Thousands Who Trust ATL Airports Limo</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        We’ve served Fortune 500 companies, bridal parties, international tourists, and everyday
                        travelers who want peace of mind and a touch of class. At ATL Airports Limo, you’re not just
                        booking a ride, you're choosing a better way to travel.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span>
                                Book Now
                            </span>
                        </a>
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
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