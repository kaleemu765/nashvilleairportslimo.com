<div style="position: sticky; top: 150px; z-index: 10;">

    <aside class="sid-sidebar-inner">
        <div class="sid-service-sidebar">
            <h3 class="mb-30">Our Services</h3>
            <ul class="sid-service-menu">
                <li>
                    <a wire:navigate href="{{ route('airport-transportation') }}"
                        class="{{ request()->routeIs('airport-transportation') ? 'sid-active' : '' }}">
                        Airport Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('corporate-transportation') }}"
                        class="{{ request()->routeIs('corporate-transportation') ? 'sid-active' : '' }}">
                        Corporate Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('shuttle-services') }}"
                        class="{{ request()->routeIs('shuttle-services') ? 'sid-active' : '' }}">
                        Shuttle Services <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('wedding-limo') }}"
                        class="{{ request()->routeIs('wedding-limo') ? 'sid-active' : '' }}">
                        Wedding Limo <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('prom-limo') }}"
                        class="{{ request()->routeIs('prom-limo') ? 'sid-active' : '' }}">
                        Prom Limo <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('bachelor-parties') }}"
                        class="{{ request()->routeIs('bachelor-parties') ? 'sid-active' : '' }}">
                        Bachelor Parties <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('hourly-limo') }}"
                        class="{{ request()->routeIs('hourly-limo') ? 'sid-active' : '' }}">
                        Hourly Limo <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('special-occasions') }}"
                        class="{{ request()->routeIs('special-occasions') ? 'sid-active' : '' }}">
                        Special Occasions <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('tours-and-sightseeing') }}"
                        class="{{ request()->routeIs('tours-and-sightseeing') ? 'sid-active' : '' }}">
                        Tours & Sightseeing <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('funeral-transportation') }}"
                        class="{{ request()->routeIs('funeral-transportation') ? 'sid-active' : '' }}">
                        Funeral Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('sports-events') }}"
                        class="{{ request()->routeIs('sports-events') ? 'sid-active' : '' }}">
                        Sports Events <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('hotel-transportation') }}"
                        class="{{ request()->routeIs('hotel-transportation') ? 'sid-active' : '' }}">
                        Hotel Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('wine-tours') }}"
                        class="{{ request()->routeIs('wine-tours') ? 'sid-active' : '' }}">
                        Wine Tours <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('chauffeur-service') }}"
                        class="{{ request()->routeIs('chauffeur-service') ? 'sid-active' : '' }}">
                        Chauffeur Service <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sid-sidebar-cta">
            <h3>Need a Ride?</h3>
            <p>Book your luxury transportation today and travel with peace of mind.</p>
            <div class="d-flex justify-content-center gap-2">
                <a wire:navigate href="{{ route('book-online') }}" class="btn btn-bin btn-yellow">
                    <span>Book Online</span>
                </a>
                <a href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                    <span>Call Us</span>
                </a>
            </div>
        </div>
    </aside>
</div>