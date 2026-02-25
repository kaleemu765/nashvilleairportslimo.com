<div>
    <div class="page-title-style01 page-title-negative-top pt-bkg18">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Blogs</h1>

                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">
                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrum-list">
                                <a class="text-yellow">Blogs</a>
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

    <section class="latest-news pt-70 pb-70" style="background-color: white">
        <div class="container" style="display: flow-root">
            <div class="section-title">
                <div class="custom-heading02" style="font-size: 14px; margin: 36px 20px">
                    <h2 style="font-size: 45px">Our Blogs</h2>
                    <p>Explore Our Blogs</p>
                </div>
            </div>
            <div class="row services">
                <div class="mb-20 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-feature-box">
                        <div class="service-media">
                            <img src="{{
                                    asset('img/blogs/land-relax-and-go.webp')
                                }}" wire:loading.remove alt="Why Airport Limo Services in Atlanta are
                                    the Best Choice for Stress-Free Travel" />
                        </div>
                        <!-- .service-media end -->
                        <div class="service-body">
                            <div class="custom-heading">
                                <h4>
                                    Land, Relax, and Go: Maximize Your Time in
                                    Atlanta
                                </h4>
                            </div>
                            <!-- .custom-heading end -->
                            <p class="sub-p-font-size1">
                                Arriving in a new city shouldn't be stressful.
                                Discover how the right airport transportation
                                service can transform your travel experience,
                                saving you hours of hassle and starting your
                                trip, whether for business or the 2026 FIFA
                                World Cup, on the perfect note.
                            </p>
                            <br />
                            <div class="row">
                                <div class="col-md-12">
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
                <!-- .col-md-4 end -->
            </div>
            <!-- .row end -->
        </div>
    </section>

    <livewire:components.cta-section />
</div>