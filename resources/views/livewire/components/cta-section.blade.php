<div>
    <!-- Call to Action Section -->
    <div class="page-content parallax parallax01"
        style="padding-top: 100px !important; padding-bottom: 100px !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="call-to-action clearfix">
                        <div class="text">
                            <h2 style="color: #fff;">Book Your Ride Today!</h2>
                            <p style="color: #fff;">
                                Whether it’s airport service, a special event, or <a wire:navigate style="color: #e8b46f;" href="{{ route('our-fleet') }}">business travel ATL Airports Limo</a> is here for you. Booking is fast and simple through our website or phone line. Experience Atlanta with comfort, class, and complete peace of mind.
                            </p>
                        </div><!-- .text end -->

                        <div class="button-group mb-50">

                            <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}" class="btn btn-bin-transparent ">
                                <span style="color: #e8b470;">Call Now</span>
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
