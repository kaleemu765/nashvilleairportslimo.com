<div style="position: sticky; top: 150px; z-index: 10;">

    <aside class="sid-sidebar-inner">
        <div class="sid-service-sidebar">
            <h3 class="mb-30">Our Blogs</h3>
            <ul class="sid-service-menu">
                <li>
                    <a wire:navigate href="{{ route('blogs') }}"
                        class="{{ request()->routeIs('blogs') ? 'sid-active' : '' }}">
                        All Blogs <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('clarksville-regional-airport') }}"
                        class="{{ request()->routeIs('clarksville-regional-airport') ? 'sid-active' : '' }}">
                        Clarksville Regional Airport Limo Service <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('smyrna-airport-limo') }}"
                        class="{{ request()->routeIs('smyrna-airport-limo') ? 'sid-active' : '' }}">
                        Smyrna Airport Limo Service <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('nashville-international-airport') }}"
                        class="{{ request()->routeIs('nashville-international-airport') ? 'sid-active' : '' }}">
                        Nashville International Airport (BNA) Limo Service <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('premium-sporting-events-transportation') }}"
                        class="{{ request()->routeIs('premium-sporting-events-transportation') ? 'sid-active' : '' }}">
                        Premium Sporting Events Transportation Service for FIFA World Cup 2026 in Atlanta
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                {{-- <li>
                    <a wire:navigate href="#" class="">
                        Land, Relax, and Go <i class="bi bi-chevron-right"></i>
                    </a>
                </li> --}}
            </ul>
        </div>

        <div class="sid-sidebar-cta mb-4">
            <h3>Plan Your Trip</h3>
            <p>Reliable airport transfers across Nashville and Clarksville. Book your luxury ride now!</p>
            <div class="d-flex justify-content-center gap-2">
                <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow">
                    <span>Book Online</span>
                </a>
                <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                    <span>Call Now</span>
                </a>
            </div>
        </div>
    </aside>
</div>