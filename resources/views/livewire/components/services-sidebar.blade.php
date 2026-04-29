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
                    <a wire:navigate href="#">
                        Corporate Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Wedding Limo <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Prom Limo <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Wine Tours <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Funeral Transportation <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Sports Events <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Special Occasions <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <li>
                    <a wire:navigate href="#">
                        Tours & Sightseeing <i class="bi bi-chevron-right"></i>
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
                <a wire:navigate href="tel:{{ config('site.contact_number_tel') }}" class="btn btn-bin-transparent">
                    <span>Call Us</span>
                </a>
            </div>
        </div>
    </aside>
</div>