<div>
    <!-- Call to Action Section -->
    <div class="page-content parallax parallax01"
        style="padding-top: 100px !important; padding-bottom: 100px !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="call-to-action clearfix">
                        <div class="text">
                            <h2 style="color: #fff;">Easy Booking + Reliable Rides</h2>
                            <p style="color: #fff;">
                                Booking with Florida Airport Limo is simple. Choose your vehicle, pickup location, and
                                time, and leave the rest to us. Our fleet includes luxury sedans, SUVs, stretch
                                limousines, and executive cars equipped for comfort and style.
                            </p>
                        </div><!-- .text end -->

                        <div class="button-group mb-50">

                            <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent ">
                                <span style="color: #8b6914;">Call Now</span>
                            </a>
                            <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-centered"
                                style="margin-right: 10px;">
                                <span>Book Now</span>
                            </a>
                        </div>
                    </div><!-- .call-to-action end -->
                </div><!-- .col-md-12 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div><!-- .page-content.parallax end -->
</div>