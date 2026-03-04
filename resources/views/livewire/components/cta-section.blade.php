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
                                From elite airport transfers at BNA to high-profile corporate events and special
                                celebrations, <a wire:navigate style="color: #e8b46f;"
                                    href="{{ route('our-fleet') }}">Nashville Airports Limo</a> is your trusted partner
                                for refined travel. Our booking process is streamlined and efficient, ensuring you
                                experience the very best of Nashville with unparalleled comfort and sophistication.
                            </p>
                        </div><!-- .text end -->

                        <div class="button-group mb-50">

                            <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent ">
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