<div>

    <div class="page-title-style01 page-title-negative-top pt-bkg09">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Airport Transportation</h1>

                    <p class="breadcrum-p">
                        Elevate your travel experience with our premier airport transfer solutions. We offer dependable,
                        24/7 luxury transportation to and from Nashville International Airport (BNA) and all regional
                        aviation centers in Middle Tennessee.
                    </p>
                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">
                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('our-services') }}">Services</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow">Airport Transportation</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content pt-100 pb-100">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8 order-lg-1">
                    <div class="sid-service-detail-wrapper">
                        <!-- Section 1: Content Left, Image Right -->
                        <div class="row align-items-center mb-50">
                            <div class="col-md-6 mb-30">
                                <div class="sid-service-detail-content">
                                    <h2>Luxury Airport Transfers in Nashville</h2>
                                    <p>
                                        Experience the ultimate in comfort and dependability with our specialized
                                        Nashville airport transportation services. At Nashville Airports Limo, we
                                        understand that travel can be demanding, which is why we've refined our service
                                        to be as smooth and relaxing as possible.
                                    </p>
                                    <p>
                                        Whether you are arriving at Nashville International Airport (BNA) or departing
                                        from a private airfield, our professional chauffeurs are prepared to greet you
                                        with a tailored experience and executive-level care.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-30">
                                <div class="sid-service-detail-image">
                                    <img src="{{ asset('img/service-secs/airport-transfers.webp') }}"
                                        alt="Airport Transportation" width="660" height="440" class="img-fluid">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Image Left, Content Right -->
                        <div class="row align-items-center mb-50">
                            <div class="col-md-6 order-md-2 mb-30">
                                <div class="sid-service-detail-content">
                                    <h2>Punctuality Guaranteed</h2>
                                    <p>
                                        We monitor all arriving flights in real-time to ensure that your chauffeur is
                                        there waiting for you, regardless of whether your flight is early or delayed.
                                        Our meet-and-greet service takes the guesswork out of finding your ride.
                                    </p>
                                    <p>
                                        Our diverse fleet of luxury sedans and SUVs is immaculately maintained,
                                        providing a quiet and productive environment for business travelers or a
                                        relaxing start to a vacation for families and individuals.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 order-md-1 mb-30">
                                <div class="sid-service-detail-image">
                                    <img src="{{ asset('img/pics/about-sec-page.webp') }}" alt="Punctual Service"
                                        width="660" height="440" class="img-fluid">
                                </div>
                            </div>
                        </div>

                        <!-- Additional Paragraphs -->
                        <div class="sid-service-extra-content mt-40">
                            <h3>A Better Way to Travel</h3>
                            <p>
                                Skip the long taxi lines and the unpredictability of ride-share apps. With a pre-booked
                                airport transfer from Nashville Airports Limo, you get the peace of mind that comes with
                                knowing your high-end vehicle and professional driver are reserved exclusively for you.
                            </p>
                            <p>
                                From the moment you land to the moment you reach your destination, our focus is on your
                                safety, comfort, and satisfaction. We handle the luggage, navigate the traffic, and
                                ensure you arrive on time and in style.
                            </p>

                            <h3 class="mt-40">Serving All Major Areas in Middle Tennessee</h3>
                            <p>
                                While our expertise lies in airport arrivals and departures, we offer comprehensive
                                transportation solutions throughout the entire Nashville metropolitan area and beyond.
                                Whether you are heading to a Music Row studio, a corporate office in Brentwood, or a
                                private estate in Franklin, we provide the luxury you deserve.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 order-lg-2">
                    <livewire:components.services-sidebar />
                </div>
            </div>
        </div>
    </div>

    <livewire:components.cta-section />
</div>