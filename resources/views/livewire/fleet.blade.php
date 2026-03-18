<div>
    <div class="page-title-style01 page-title-negative-top pt-bkg12">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Discover Our Premium Nashville Limo Fleet</h1>
                    <p class="breadcrum-p">
                        Explore our elite Nashville limo fleet, featuring luxury sedans, spacious SUVs, executive
                        Sprinters, and professional charter buses. Ideal for Nashville International Airport (BNA)
                        transfers, elegant weddings, and high-profile corporate travel.
                    </p>
                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">
                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow">Our Fleet</a>
                            </li>
                        </ul>
                        <!-- .breadcrumb end -->
                    </div>
                    <!-- .breadcrumb-container end -->
                </div>
                <!-- .col-md-12 end -->
            </div>
            <!-- .row end -->
        </div>
        <!-- .container end -->
    </div>
    <!-- new fleets  -->
    <section class="latest-news pt-70 pb-70" style="background-color: white">
        <div class="container" style="display: flow-root">
            <div class="section-title">
                <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                    <h2 style="font-size: 45px; margin-bottom: 20px">
                        Premium Vehicles for Every Occasion
                    </h2>
                    <p>
                    <p>
                        At Nashville Airports Limo, we take immense pride in maintaining a diverse and sophisticated
                        fleet of high-end vehicles. Whether you require a refined airport transfer to BNA, executive
                        transportation for a board meeting, or an elegant ride for a special celebration, our fleet is
                        designed to provide unparalleled luxury and reliability.
                    </p>
                </div>
            </div>
            <!-- Latest post loop -->
            <div class="fleet-grid">
                
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/hyundai-genesis.webp') }}"
                            alt="Tesla Model S Exterior" width="403" height="260" class="card-image" id="img1">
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

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/lincoln-mkt.webp') }}"
                            alt="BMW i7 Exterior" width="403" height="260" class="card-image" id="img2">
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

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/cadillac-xts.webp') }}"
                            alt="Mercedes-AMG C63 Exterior" width="403" height="260" class="card-image" id="img3">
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

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/mercedes-s550.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img4">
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
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img5">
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
                        <img src="{{ asset('img/our-fleet/cadillac-escalade.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img6">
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

                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/lincoln-town-stretch.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img7">
                        <div class="card-label">Luxury Limousine</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(7, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(7, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Lincoln Town Stretch</div>
                            </div>
                            <p class="card-description">
                                Passengers: 10 | Bags: 6 | Luxury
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
                        <img src="{{ asset('img/our-fleet/lincoln-mkt-stretch.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img8">
                        <div class="card-label">Luxury Limousine</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(8, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(8, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Lincoln MKT Stretch</div>
                            </div>
                            <p class="card-description">
                                Passengers: 10 | Bags: 6 | Luxury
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
                        <img src="{{ asset('img/our-fleet/mercedes-sprinter.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img9">
                        <div class="card-label">Luxury Sprinter</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(9, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(9, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Mercedes Sprinter</div>
                            </div>
                            <p class="card-description">
                                Passengers: 14 | Bags: 14 | Luxury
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
                        <img src="{{ asset('img/our-fleet/escalade-limo.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img10">
                        <div class="card-label">Luxury Limousine</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(10, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(10, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Escalade Limo</div>
                            </div>
                            <p class="card-description">
                                Passengers: 20 | Bags: 5 | Luxury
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
                        <img src="{{ asset('img/our-fleet/black-hummer-limo.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img11">
                        <div class="card-label">Luxury Limousine</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(11, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(11, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Black Hummer Limo</div>
                            </div>
                            <p class="card-description">
                                Passengers: 20 | Bags: 5 | Luxury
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
                        <img src="{{ asset('img/our-fleet/mercedes-sprinter-limo.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img12">
                        <div class="card-label">Luxury Limousine</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(12, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(12, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Mercedes Sprinter Limo</div>
                            </div>
                            <p class="card-description">
                                Passengers: 16 | Luxury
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
                <!-- Party Bus -->
                <div class="fleet-card">
                    <div class="card-image-section">
                        <img src="{{ asset('img/our-fleet/party-bus.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img16">
                        <div class="card-label">Luxury Bus</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(16, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(16, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Party Bus</div>
                            </div>
                            <p class="card-description">
                                Passengers: 40 | Luxury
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
                        <img src="{{ asset('img/our-fleet/mini-bus-25-passengers.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img13">
                        <div class="card-label">Luxury Bus</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(13, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(13, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">Mini Bus 25 Passengers</div>
                            </div>
                            <p class="card-description">
                                Passengers: 25 | Luxury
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
                        <img src="{{ asset('img/our-fleet/44-passengers-bus.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img14">
                        <div class="card-label">Luxury Bus</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(14, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(14, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">44 Passengers Bus</div>
                            </div>
                            <p class="card-description">
                                Passengers: 44 | Luxury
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
                        <img src="{{ asset('img/our-fleet/55-passengers-bus.webp') }}"
                            alt="Range Rover Velar Exterior" width="403" height="260" class="card-image" id="img15">
                        <div class="card-label">Luxury Bus</div>
                        <div class="toggle-buttons">
                            <button class="toggle-btn active" onclick="switchImage(15, 'ext')">Ext</button>
                            <button class="toggle-btn" onclick="switchImage(15, 'int')">Int</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <div class="card-header">
                                <div class="card-title">55 Passengers Bus</div>
                            </div>
                            <p class="card-description">
                                Passengers: 55 | Luxury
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

        </div>
    </section>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5">
        <div class="container">
            <div class="row">
                <!-- Explore Our Luxury Fleet Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px">
                        <h3>Explore Our Luxury Fleet</h3>
                    </div>

                    <h3>Luxury Sedans</h3>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Ideal for: Business travel, airport transfers, executive commutes
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: Up to 3 passengers</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Features: Plush leather seats, climate
                                    control, Wi-Fi, professional chauffeur
                                </p>
                            </div>
                        </li>
                    </ul>

                    <h3>Stretch Limousines</h3>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Ideal for: Weddings, proms, nights out, VIP
                                    events
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: 6-10 passengers</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Features: Mood lighting, premium sound
                                    system, minibar, spacious seating
                                </p>
                            </div>
                        </li>
                    </ul>

                    <h3>SUV Limousines (Escalade, Suburban)</h3>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Ideal for: Group travel, corporate teams,
                                    luxury family trips
                                </p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: 6-8 passengers</p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: 6-8 passengers</p>
                            </div>
                        </li>
                    </ul>

                    <h3>Sprinter Vans & Executive Vans</h3>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Ideal for: Large groups, corporate shuttles,
                                    wedding parties
                                </p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: 10-14 passengers</p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Features: Comfortable seating, luggage
                                    space, climate control
                                </p>
                            </div>
                        </li>
                    </ul>

                    <h3>Coach Buses</h3>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Ideal for: Corporate events weddings, large group
                                    transfers
                                </p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>Capacity: 20-50+ passengers</p>
                            </div>
                        </li>

                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <p>
                                    Features: Restroom facilities, reclining
                                    seats, entertainment systems
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="order-first col-md-6 animated triggerAnimation zoomIn order-md-1" data-animate="zoomIn"
                    style="opacity: 1">
                    <img src="{{
                            asset('img/our-fleet/explore-our-luxury-fleet.webp')
                        }}" wire:loading.remove alt="Explore Our Luxury Fleet" width="660" height="1169" class="img-fluid" />
                </div>
                <!-- .col-md-6 end -->
            </div>
            <!-- .row end -->
        </div>
        <!-- .container end -->
    </div>

    <div class="page-content pb-50 pt-50">
        <div class="container">
            <div class="row">
                <!-- Image Section -->
                <div class="col-md-6 animated triggerAnimation zoomIn" data-animate="zoomIn" style="opacity: 1">
                    <img src="{{
                            asset('img/our-fleet/why-choose-our-fleet.webp')
                        }}" wire:loading.remove alt="Why Choose Our Fleet?" width="660" height="449" class="img-fluid" />
                </div>
                <!-- .col-md-6 end -->
                <!-- Why Choose Our Fleet Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px">
                        <h3>Why Choose Our Fleet?</h3>
                    </div>

                    <ul class="fa-ul large-icons">
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <h4>Luxury & Comfort</h4>
                                <p>Impeccably maintained, high-end interiors</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <h4>Punctuality</h4>
                                <p>On-time pickups for flights and events</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <h4>Professional Chauffeurs</h4>
                                <p>
                                    Courteous, experienced, and safety-focused
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container animated triggerAnimation zoomIn" data-animate="zoomIn"
                                style="opacity: 1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="li-content">
                                <h4>24/7 Availability</h4>
                                <p>Ready to serve you anytime</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- .col-md-6 end -->
            </div>
            <!-- .row end -->
        </div>
        <!-- .container end -->
    </div>

    <div class="page-content pb-50 pt-50" style="background-color: #f5f5f5">
        <div class="container">
            <div class="row">
                <!-- About Us Section -->
                <div class="col-md-6">
                    <div class="custom-heading" style="margin-top: 20px">
                        <h2>Book Your Ride Today!</h2>
                    </div>

                    <p class="sub-p-font-size1">
                        From sleek executive sedans to spacious group transportation solutions,
                        Nashville Airports Limo provides the ideal vehicle to match your specific itinerary.
                    </p>

                    <div class="table-container">
                        <div class="custom-heading" style="margin-top: 20px">
                            <h2 class="table-title">
                                Nashville Limo Service Rates
                            </h2>
                        </div>

                        <table class="pricing-table" id="pricingTable">
                            <thead>
                                <tr>
                                    <th>Vehicle Type</th>
                                    <th>Price ($)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sedan</td>
                                    <td>$80 - $850+</td>
                                </tr>
                                <tr>
                                    <td>Mini SUV</td>
                                    <td>$90 - $1050+</td>
                                </tr>
                                <tr>
                                    <td>SUV</td>
                                    <td>$110 - $1450+</td>
                                </tr>
                                <tr>
                                    <td>Stretch Limo</td>
                                    <td>250 - $3000+</td>
                                </tr>
                                <tr>
                                    <td>Sprinter Van</td>
                                    <td>$250 - $3250+</td>
                                </tr>
                                <tr>
                                    <td>Mini Coach</td>
                                    <td>$400 - $4000+</td>
                                </tr>
                                <tr>
                                    <td>55-Passenger Coach</td>
                                    <td>$900 - $5000+</td>
                                </tr>
                            </tbody>
                        </table>
                        <small style="font-weight: 900">The price varies on the type of service and pickup
                            and destination points</small>
                    </div>

                    <!-- Buttons Section -->
                    <div class="mt-15 d-flex justify-content-start">
                        <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow me-2">
                            <span> Book Now </span>
                        </a>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                            <span style="color: #8b6914"> Call Now </span>
                        </a>
                    </div>
                </div>
                <!-- .col-md-6 end -->

                <!-- Image Section -->
                <div class="order-first col-md-6 animated triggerAnimation zoomIn order-md-1" data-animate="zoomIn"
                    style="opacity: 1">
                    <img src="{{
                            asset('img/our-fleet/book-your-ride-today.webp')
                        }}" wire:loading.remove alt="Book Your Ride Today!" width="660" height="449" class="img-fluid" />
                </div>
                <!-- .col-md-6 end -->
            </div>
            <!-- .row end -->
        </div>
        <!-- .container end -->
    </div>

    <livewire:components.cta-section />

</div>
