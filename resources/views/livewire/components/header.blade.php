<div>
    <div id="preloader">
        <div class="loader-content">
            <div class="loader-circle"></div><img src="{{ asset('img/web-logo.svg') }}" alt="Loading..."
                width="80" height="51" class="loader-logo">
        </div>
    </div>

    <div class="header-wrapper header-transparent">
        <header id="header" class="mt-0 header-style01 header-color-change">
            <!-- .container start -->
            <div class="container">
                <!-- .main-nav start -->
                <!-- .row start -->
                <div class="row">
                    <div class="col-md-12 position-static">
                        <nav class="navbar navbar-expand-lg navbar-white justify-content-center">

                            <div class="collapse navbar-collapse" id="navbarNavDropdown" style="flex-grow: unset;">
                                <ul class="navbar-nav d-flex align-items-center" style="gap: 20px;">
                                    <li class="nav-item">
                                        <a wire:navigate class="nav-link {{ $currentRoute === 'home' ? 'active' : '' }}"
                                            href="/">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'book-online' ? 'active' : '' }}"
                                            href="{{ route('book-online') }}">Book Now</a>
                                    </li>
                                    <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'about-us' ? 'active' : '' }}"
                                            href="{{ route('about-us') }}">About Us</a>
                                    </li>

                                    <li class="nav-item">
                                        <div class="sticky-logo-wrapper">
                                            <div class="logo-border">
                                                <a wire:navigate href="{{ route('home') }}" class="navbar-brand">
                                                    <img src="{{ asset('img/web-logo.svg') }}" fetchpriority="high"
                                                        width="150" height="95" alt="Nashville Airports Limo | Logo">
                                                </a>
                                            </div>
                                        </div>
                                    </li>

                                    <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'our-services' ? 'active' : '' }}"
                                            href="{{ route('our-services') }}">Our
                                            Services</a>
                                    </li>

                                    <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'our-fleet' ? 'active' : '' }}"
                                            href="{{ route('our-fleet') }}">Our
                                            Fleet</a>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'blogs' ? 'active' : '' }}"
                                            href="{{ route('blogs') }}">Blogs</a>
                                    </li> -->

                                    <li class="nav-item">
                                        <a wire:navigate
                                            class="nav-link {{ $currentRoute === 'contact-us' ? 'active' : '' }}"
                                            href="{{ route('contact-us') }}">Contact Us</a>
                                    </li>

                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Mobile Header (Visible only on sm and md screens) -->
    <header id="mobile-header" class="d-lg-none mob-header"
        style="background-color: #000; color: white; padding: 15px; border-bottom: 1px solid #333; position: fixed; top: 0; left: 0; right: 0; z-index: 1001;">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <a wire:navigate href="{{ route('home') }}"><img src="{{ asset('img/web-logo.svg') }}" width="80"
                    height="51" fetchpriority="high" alt="Nashville Airports Limo | Mobile Logo"></a>
            <!-- Menu Button for Offcanvas -->
            <button class="" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                style="background: #000; border: 1px solid #000;" aria-controls="offcanvasRight" aria-label="Open menu">
                <svg style="color: #fff" xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                    class="bi bi-list" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11zm0-4a.5.5 0 0 1 0-1h11a.5.5 0 0 1
                       0 1h-11zm0-4a.5.5 0 0 1 0-1h11a.5.5 0 0 1
                       0 1h-11z" />
                </svg>
            </button>
        </div>
    </header><!--  -->


    <!-- Offcanvas Navigation for Mobile and Tablet (Visible only on sm and md screens) -->
    <div class="offcanvas offcanvas-custom offcanvas-end offcanvas-media-que" tabindex="-1" data-bs-backdrop="false"
        id="offcanvasRight" aria-labelledby="offcanvasRightLabel"
        style="background-color: black; color: white; margin-top:0px !important;">
        <div class="offcanvas-header">
            <!-- Logo -->
            <a wire:navigate href="/"><img src="{{ asset('img/web-logo.svg') }}" alt="Nashville Logo"
                    width="110" height="70" class="mt-10 ml-15"></a>
            <!-- Close Button -->
            <button type="button" class="text-white btn-close text-reset"
                style="font-size: 25px; background: transparent;" data-bs-dismiss="offcanvas" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-x"
                    viewBox="0 0 16 16">
                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1
                       .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707
                       l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8
                       4.646 5.354a.5.5 0 0 1 0-.708z" />
                </svg>
            </button>
        </div>
        <div class="offcanvas-body d-flex flex-column" style="margin-right: -4px !important;">
            <ul class="mb-auto nav flex-column mb-booking">
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link mob-off-pad {{ $currentRoute === 'home' ? 'active' : '' }}"
                        href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'book-online' ? 'active' : '' }}"
                        href="{{ route('book-online')}}">Book Now</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'about-us' ? 'active' : '' }}"
                        href="{{ route('about-us')}}">About Us</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'our-services' ? 'active' : '' }}"
                        href="{{ route('our-services') }}">Our Services</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'our-fleet' ? 'active' : '' }}"
                        href="{{ route('our-fleet')}}">Our Fleet</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'blogs' ? 'active' : '' }}"
                        href="{{ route('blogs')}}">Blogs</a></li>
                <li class="nav-item"><a wire:navigate data-bs-dismiss="offcanvas"
                        class="nav-link text-white mob-off-pad {{ $currentRoute === 'contact-us' ? 'active' : '' }}"
                        href="{{ route('contact-us')}}">Contact</a></li>
            </ul>

            <div class="mt-auto">
                <!-- Contact Info -->
                <div class="mb-3">
                    <p class="mb-3 text-yellow">Contact Us:</p>

                    <!-- Phone Number -->
                    <p>
                        <svg style="color: #8b6914; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="13"
                            height="13" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                        </svg>
                        <a href="tel:{{ config('site.contact_number_tel') }}" class="mb-3 text-white">{{ config('site.contact_number')
                            }}</a>
                    </p>

                    <!-- Email -->
                    <p>
                        <svg style="color: #8b6914; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                            <path
                                d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z" />
                        </svg>
                        <a href="mailto:{{ config('site.email_address') }}" class="mb-3 text-white">{{ config('site.email_address')
                            }}</a>
                    </p>

                    <!-- Address -->
                    <p class="text-white">
                        <svg style="color: #8b6914; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                            <path
                                d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                        </svg>Nashville, Tennessee
                    </p>

                </div>

                <!-- Social Media Icons (Left Aligned with Spacing) -->
                <div class="d-flex">
                    <a href="https://www.facebook.com/nashvilleairportslimo" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"
                        class="text-yellow me-3"><svg style="margin-bottom: 3px" xmlns="http://www.w3.org/2000/svg"
                            width="13" height="13" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                            <path
                                d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                        </svg></a>
                    <a href="https://x.com/nashvillelimo" target="_blank" rel="noopener noreferrer" aria-label="Follow us on X (Twitter)" class="text-yellow me-3"><svg
                            style="margin-bottom: 3px" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                            fill="currentColor" class="bi bi-twitter-x" viewBox="0 0 16 16">
                            <path
                                d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
                        </svg></a>
                    <a href="https://www.instagram.com/nashvilleairportslimo/" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"
                        class="text-yellow me-3"><svg style="margin-bottom: 3px" xmlns="http://www.w3.org/2000/svg"
                            width="13" height="13" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                            <path
                                d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
                        </svg></a>
                </div>
            </div>
        </div>
    </div>

    <script>(function(){var done=false;function reveal(){if(done)return;done=true;document.body.classList.add('loaded');}function attachHero(){var img=document.querySelector('.carousel-item.active img');if(img){if(img.complete&&img.naturalWidth>0){reveal();return;}img.addEventListener('load',reveal,{once:true});img.addEventListener('error',reveal,{once:true});}}if(document.readyState!=='loading'){attachHero();}else{document.addEventListener('DOMContentLoaded',attachHero);}window.addEventListener('load',reveal,{once:true});})();</script>

</div>