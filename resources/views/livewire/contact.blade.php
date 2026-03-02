<div>
    <div class="page-title-style01 page-title-negative-top pt-bkg11">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Contact Us</h1>

                    <div class="breadcrumb-container">
                        <ul class="breadcrumb clearfix">
                            <li class="breadcrum-list">
                                <a class="text-yellow" wire:navigate href="{{ route('home') }}">Home</a>
                            </li>
                            <span>/</span>
                            <li class="breadcrum-list">
                                <a class="text-yellow">Contact Us</a>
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
    <div class="page-content pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="custom-heading">
                        <h3>Get In Touch</h3>
                        <div class="row">
                            @if (session()->has('message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>{{ session()->get('message') }}:</strong>
                                Thank you for submitting your request! We have
                                received it successfully and will respond to you
                                promptly.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            @endif @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>{{ session()->get('message') }}</strong>
                                Oops! Something went wrong and your request was
                                not submitted. Please try again.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>

                    <livewire:components.contact-us-form />
                </div>

                <div class="col-md-6">
                    <div class="custom-heading">
                        <h3>Our Location</h3>
                    </div>
                    <!-- .custom-heading end -->
                    <div class="iframe" style="
                            position: relative;
                            padding-bottom: 60%;
                            height: 0;
                            overflow: hidden;
                            margin-bottom: 20px;
                        ">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4082.633064428179!2d-84.34227642371849!3d33.73612173435549!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88f501664708c0df%3A0x9121cc96d81f2008!2s662%20East%20Side%20Ave%20SE%2C%20Atlanta%2C%20GA%2030316%2C%20USA!5e1!3m2!1sen!2s!4v1736272573967!5m2!1sen!2s"
                            width="100%" height="370px" style="border: 0" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="custom-heading">
                        <h4 style="margin-bottom: 10px !important">
                            Contact Information
                        </h4>
                    </div>
                    <!-- .custom-heading end -->

                    <div class="contact-detail">
                        <svg style="color: #e8b46f; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                        </svg>
                        <span class="text-big">
                            <a href="tel:{{ env('CONTACT_NUMBER_TEL') }}">{{
                                env("CONTACT_NUMBER")
                                }}</a>
                        </span>
                    </div>
                    <div class="contact-detail">
                        <svg style="color: #e8b46f; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                            <path
                                d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z" />
                        </svg>
                        <span class="text-big">
                            <a href="mailto:{{ env('EMAIL_ADDRESS') }}">{{
                                env("EMAIL_ADDRESS")
                                }}</a>
                        </span>
                    </div>
                    <div class="contact-detail">
                        <svg style="color: #e8b46f; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                            <path
                                d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                        </svg>
                        <span class="text-big">
                            <a style="cursor: pointer">662 East Side Ave SE Atlanta, GA 30316</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>