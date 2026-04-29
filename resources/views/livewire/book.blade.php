<div>
    <div class="page-title-style01 page-title-negative-top pt-bkg10">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Book Now</h1>
                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">

                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow">Book Online</a>
                            </li>
                        </ul><!-- .breadcrumb end -->
                    </div><!-- .breadcrumb-container end -->
                </div><!-- .col-md-12 end -->
            </div><!-- .row end -->
        </div><!-- .container end -->
    </div>
    <div class="p-10 text-center container-fluid" style="background-color: #e8b470">
        <p style="font-size: 20px; font-weight: 500; padding-top: 15px">Get 10% Off On All Services! Call us at <a
                style="font-weight: 700;"
                href="tel:{{ config('site.contact_number_tel') }}">{{ config('site.contact_number') }}</a> or
            use our form below to get a quote now</p>
    </div>

    <div class="container section-title reserv-booking">
        <div id="bro_reservation-container" style="position:relative;">
            <div id="loader" class="loader" style="display: flex;">
                <div class="spinner-border" style="margin-top: 20px; color: #e8b470;" role="status"></div>
            </div>

            <!-- BRO Reservation Widget Target -->
            <a id="bro_reservation" href="https://book.mylimobiz.com/v4/airportslimosvc" data-ores-widget="website"
                data-ores-alias="airportslimosvc">
                Online Reservations
            </a>
        </div>

        <script type="text/javascript">
            var loader = document.getElementById('loader');
            var broReservation = document.getElementById('bro_reservation');

            if (loader) loader.style.display = 'flex';

            (function () {
                var po = document.createElement('script');
                po.type = 'text/javascript';
                po.async = true;
                po.src = 'https://book.mylimobiz.com/v4/widgets/widget-loader.js';

                po.onload = function () {
                    setTimeout(function () {
                        if (loader) loader.style.display = 'none';
                        if (broReservation) broReservation.style.display = 'block';
                    }, 800);
                };

                var s = document.getElementsByTagName('script')[0];
                s.parentNode.insertBefore(po, s);
            })();
        </script>
    </div>

</div>