<?php
use App\Livewire\About;
use App\Livewire\Book;
use App\Livewire\Fleet;
use App\Livewire\Home;
use App\Livewire\Services;
use App\Livewire\Blogs;
use App\Livewire\Contact;

// Services
use App\Livewire\Services\AirportTransportation;
use App\Livewire\Services\BachelorParties;
use App\Livewire\Services\ChauffeurService;
use App\Livewire\Services\CorporateTransportation;
use App\Livewire\Services\FuneralTransportation;
use App\Livewire\Services\HotelTransportation;
use App\Livewire\Services\HourlyLimo;
use App\Livewire\Services\PromLimo;
use App\Livewire\Services\ShuttleServices;
use App\Livewire\Services\SpecialOccasion;
use App\Livewire\Services\SportsEvents;
use App\Livewire\Services\ToursAndSightseeing;
use App\Livewire\Services\WeddingLimo;
use App\Livewire\Services\WineTours;

// Blogs
use App\Livewire\Blogs\ClarksvilleRegionalAirport;
use App\Livewire\Blogs\SmyrnaAirportLimo;
use App\Livewire\Blogs\NashvilleInternationalAirport;
use App\Livewire\Blogs\PremiumSportingEventsTransportation;

// Blogs Routes
Route::prefix('blogs')->group(function () {
    Route::get('clarksville-regional-airport', ClarksvilleRegionalAirport::class)->name('clarksville-regional-airport');
    Route::get('smyrna-airport-limo', SmyrnaAirportLimo::class)->name('smyrna-airport-limo');
    Route::get('nashville-international-airport', NashvilleInternationalAirport::class)->name('nashville-international-airport');
    Route::get('best-sporting-events-transportation-service-for-fifa-world-cup-2026-matches-in-atlanta', PremiumSportingEventsTransportation::class)->name('premium-sporting-events-transportation');
});

// Home
Route::get('/', Home::class)->name('home');
Route::get('about-us', About::class)->name('about-us');
Route::get('book-online', Book::class)->name('book-online');
Route::get('our-services', Services::class)->name('our-services');
Route::get('our-fleet', Fleet::class)->name('our-fleet');
Route::get('blogs', Blogs::class)->name('blogs');
Route::get('contact-us', Contact::class)->name('contact-us');

// Services
Route::get('our-services/airport-transportation', AirportTransportation::class)->name('airport-transportation');
Route::get('our-services/shuttle-services', ShuttleServices::class)->name('shuttle-services');
Route::get('our-services/hourly-limo-service', HourlyLimo::class)->name('hourly-limo');
Route::get('our-services/bachelor-parties', BachelorParties::class)->name('bachelor-parties');
Route::get('our-services/wedding-limo', WeddingLimo::class)->name('wedding-limo');
Route::get('our-services/prom-limo', PromLimo::class)->name('prom-limo');
Route::get('our-services/funeral-transportation', FuneralTransportation::class)->name('funeral-transportation');
Route::get('our-services/sports-events', SportsEvents::class)->name('sports-events');
Route::get('our-services/special-occasions', SpecialOccasion::class)->name('special-occasions');
Route::get('our-services/tours-and-sightseeing', ToursAndSightseeing::class)->name('tours-and-sightseeing');
Route::get('our-services/corporate-transportation', CorporateTransportation::class)->name('corporate-transportation');
Route::get('our-services/hotel-transportation', HotelTransportation::class)->name('hotel-transportation');
Route::get('our-services/chauffeur-service', ChauffeurService::class)->name('chauffeur-service');
Route::get('our-services/wine-tours', WineTours::class)->name('wine-tours');

