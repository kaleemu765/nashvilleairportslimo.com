<div>
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- First Slide -->
            <div class="carousel-item active" style="height: 100vh">
                <!-- Overlay -->
                <div class="overlay"></div>
                <img src="{{
                        asset('img/slider/airport-transfers-made-easy.webp')
                    }}" fetchpriority="high" class="d-block object-fit-cover w-100" rel="preload" as="image"
                    alt="Airport Transfers Made Easy With ATL Airports Limo" width="1920" height="1080"
                    style="height: 100vh" />
                <div
                    class="text-center carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                    <h1 class="text-white mb-45 slider-text-1">
                        Nashville Airports Limo Service – Luxury Limo Rides, 24/7 Pickup | ATL Airports Limo
                    </h1>
                    <p class="text-white mb-45 slider-text" style="
                            font-weight: 700;
                            text-shadow: 2px 2px 5px #000;
                        ">
                        <a style="font-size: 50px;" class="header-number-a"
                            href="tel:{{ env('CONTACT_NUMBER_TEL') }}">{{ env('CONTACT_NUMBER')
                            }}</a>
                    </p>
                    <p class="lead slider-text-p" style="font-weight: 500 !important">
                        Book a reliable Atlanta airport limo service with luxury sedans, SUVs, and buses. 24/7
                        availability, on-time pickup,</br> and service across 40+ miles around Atlanta. Call now for
                        instant booking.
                    </p>
                    <p class="text-white slider-text-p" style="font-weight: 600 !important">
                        Book your ride in just a few clicks – start now!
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
                            ATL Airports Limo | Atlanta’s Premier Airport &
                            Executive Transportation Service
                        </h2>
                    </div>

                    <p class="sub-p-font-size1">
                        At ATL Airports Limo, we deliver reliable, professional,
                        and
                        <a wire:navigate style="color: #e8b46f" href="{{ route('our-fleet') }}"><b>luxurious
                                transportation</b></a>
                        for every occasion. Whether you’re heading to or from
                        the airport, attending a business meeting, or
                        celebrating a special event, our goal is to make your
                        journey smooth and stylish. With 24/7 availability and a
                        fleet of premium vehicles, we’re proud to be Atlanta’s
                        top choice for dependable airport limo service.
                    </p>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('about-us') }}" class="btn btn-bin btn-yellow me-2">
                            <span> Read More </span>
                        </a>
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                    </div>
                </div>
                <!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="col-md-6 order-1 order-md-2 zoomIn" data-animate="zoomIn" style="opacity: 1">
                    <img src="{{ asset('img/pics/about-sec-home.webp') }}"
                        alt="ATL Airports Limo | Atlanta’s Premier Airport & Executive Transportation Service"
                        loading="lazy" class="img-fluid" style="width: 100%; height: auto" />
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
                                Why Choose Us
                            </h2>
                            <p style="color: white">
                                Our drivers are professionally trained,
                                punctual, and dedicated to providing a
                                first-class experience from pickup to drop-off.
                                We serve Hartsfield-Jackson Atlanta
                                International Airport (ATL), PDK, and all
                                surrounding areas with personalized care and
                                attention to detail.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="icon-container">🚗</div>
                        <h3>Premium Fleet</h3>
                        <p>Luxury vehicles meticulously maintained and equipped with the latest amenities for your
                            comfort.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="icon-container">👨‍💼</div>
                        <h3>Professional Drivers</h3>
                        <p>Experienced, courteous drivers trained in excellence and dedicated to your safety and
                            satisfaction.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="icon-container">🛡️</div>
                        <h3>Safety First</h3>
                        <p>Comprehensive insurance coverage and strict safety protocols to ensure peace of mind on
                            every
                            journey.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="icon-container">⏰</div>
                        <h3>On-Time Guarantee</h3>
                        <p>Reliable scheduling and real-time tracking so you arrive at your destination right on time.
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
                    At <b>Atl Airports Limo</b>, we specialize in delivering
                    exceptional ground transportation services throughout
                    Georgia. Whether you're traveling for business, attending a
                    special event, or need reliable airport
                    transfers, our team is dedicated to providing a smooth, stylish, and
                    stress-free experience. We proudly serve Atlanta, Savannah,
                    Augusta, Macon, Athens, and surrounding areas, offering a
                    full range of transportation options tailored to your needs.
                </p>
            </div>
            <div class="row pb-50">
                <div class="col-lg-4 col-md-6 col-sm-12 mb-20">
                    <div class="service-feature-box">
                        <div class="service-media">
                            <img src="{{
                                    asset(
                                        'img/service-secs/airport-transfers.webp'
                                    )
                                }}" wire:loading.remove alt="Airport Transfer" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h4>Airport Transportation</h4>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                You deserve punctual, stress-free
                                <b>airport transfer</b> service across Georgia.
                                Serving Hartsfield-Jackson Atlanta International
                                (ATL), Savannah, Augusta, Macon and Athens
                                airports, our chauffeurs track flights and wait
                                so you don’t worry about delays. Whether you're
                                traveling for business or leisure, we offer
                                flat‑rate pricing in Atlanta and beyond.
                            </p>
                            <p class="sub-p-font-size1">
                                Expect comfort and confidence from pick‑up to
                                drop‑off. Our fleet ranges from sedans in Macon
                                to SUVs in Savannah, all driven by licensed
                                chauffeurs.
                            </p>
                            <br />
                            <div class="row">
                                <div class="col-md-12">
                                    <a wire:navigate href="#" class="btn btn-bin" style="float: left">
                                        <span> Read More </span>
                                    </a>
                                    <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin-transparent"
                                        style="float: left; margin-left: 5px">
                                        <span style="color: #e8b470">
                                            Book Now
                                        </span>
                                    </a>
                                </div>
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
                                        'img/service-secs/hourly-service.webp'
                                    )
                                }}" wire:loading.remove alt="Hourly Service" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h4>Corporate transportation</h4>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                Need a car at your beck and call in Atlanta,
                                Augusta, Athens or beyond? Our
                                <b>hourly service</b> gives you time‑based
                                flexibility at flat hourly rates with a
                                chauffeur standing by. Plan town‑to‑town
                                errands, airport runs, meetings, or shopping
                                without worrying about extra charges or wait
                                times.
                            </p>

                            <p class="sub-p-font-size1">
                                Customize your day: extra stops, extended hours,
                                or last‑minute schedule shifts, our dispatch
                                adapts. This professional option is popular with
                                executives and travelers who value time as much
                                as comfort.
                            </p>
                            <br />
                            <div class="row">
                                <div class="col-md-12">
                                    <a wire:navigate href="#" class="btn btn-bin" style="float: left">
                                        <span> Read More </span>
                                    </a>
                                    <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin-transparent"
                                        style="float: left; margin-left: 5px">
                                        <span style="color: #e8b470">
                                            Book Now
                                        </span>
                                    </a>
                                </div>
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
                                        'img/service-secs/corporate-limo.webp'
                                    )
                                }}" wire:loading.remove alt="Corporate Limo Service" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h4>Wedding limo</h4>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                For executives traveling to downtown Atlanta,
                                Savannah business centers, or Augusta
                                conventions, our
                                <b>corporate limo service</b> delivers
                                professionalism and precision. Chauffeurs arrive
                                early, dress impeccably, and make sure you reach
                                meetings punctually and comfortably.
                            </p>

                            <p class="sub-p-font-size1">
                                Whether it’s point‑to‑point rides or all‑day
                                hourly service, our tailored corporate packages
                                include receipts, easy billing, and 24/7
                                dispatch. Your image and comfort is our
                                priority. Trust us to handle the logistics so
                                you can focus on what matters—your business.
                            </p>
                            <br />
                            <div class="row">
                                <div class="col-md-12">
                                    <a wire:navigate href="#" class="btn btn-bin" style="float: left">
                                        <span> Read More </span>
                                    </a>
                                    <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin-transparent"
                                        style="float: left; margin-left: 5px">
                                        <span style="color: #e8b470">
                                            Book Now
                                        </span>
                                    </a>
                                </div>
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
                        <img src="https://images.unsplash.com/photo-1560958089-b8a46dd52d60?w=600&h=500&fit=crop"
                            alt="Tesla Model S Exterior" class="card-image" id="img1">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- BMW i7 -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="https://images.unsplash.com/photo-1600186833058-a4a6b3e48948?w=600&h=500&fit=crop"
                            alt="BMW i7 Exterior" class="card-image" id="img2">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- Mercedes-AMG C63 -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=600&h=500&fit=crop"
                            alt="Mercedes-AMG C63 Exterior" class="card-image" id="img3">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <!-- Range Rover Velar -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop"
                            alt="Range Rover Velar Exterior" class="card-image" id="img4">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop"
                            alt="Range Rover Velar Exterior" class="card-image" id="img4">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
                        </a>
                        <a href="{{ route('book-online') }}" class="btn btn-bin btn-yellow mt-2">
                            <span> Book Now </span>
                        </a>
                    </div>
                </div>

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=600&h=500&fit=crop"
                            alt="Range Rover Velar Exterior" class="card-image" id="img4">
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
                        <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent">
                            <span style="color: #e8b470"> Call Now </span>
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
                                At ATL Airports Limo, we’re committed to
                                delivering more than just transportation, we
                                provide a travel experience built around luxury,
                                reliability, and value. Our service features are
                                carefully designed to meet the expectations of
                                clients across Alpharetta, Atlanta, and all of
                                Georgia. Here’s what sets us apart:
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
                                        }}" alt="Luxury Vehicles" loading="lazy" />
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
                                        }}" alt="Professional Chauffeurs" loading="lazy" />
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
                                        }}" alt="On-Time Arrival" loading="lazy" />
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
                                        }}" alt="Affordable Rates" loading="lazy" />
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

    <livewire:components.cta-section />

</div>