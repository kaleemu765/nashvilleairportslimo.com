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
use App\Livewire\Services\CorporateTransportation;
use App\Livewire\Services\ShuttleServices;
use App\Livewire\Services\HourlyLimo;
use App\Livewire\Services\BachelorParties;
use App\Livewire\Services\WeddingLimo;
use App\Livewire\Services\PromLimo;
use App\Livewire\Services\FuneralTransportation;
use App\Livewire\Services\SportsEvents;
use App\Livewire\Services\SpecialOccasion;
use App\Livewire\Services\ToursAndSightseeing;
use App\Livewire\Services\HotelTransportation;
use App\Livewire\Services\ChauffeurService;

Route::get('/', Home::class)->name('home');
Route::get('about-us', About::class)->name('about-us');
Route::get('book-online', Book::class)->name('book-online');
Route::get('our-services', Services::class)->name('our-services');
Route::get('our-fleet', Fleet::class)->name('our-fleet');
Route::get('blogs', Blogs::class)->name('blogs');
Route::get('contact-us', Contact::class)->name('contact-us');
Route::get('sports-events', SportsEvents::class)->name('sports-events');


// Services
Route::get('services/nashville-airport-transportation', AirportTransportation::class)->name('airport-transportation');
Route::get('services/shuttle-services', ShuttleServices::class)->name('shuttle-services');
Route::get('services/nashville-hourly-limo-service', HourlyLimo::class)->name('hourly-limo');
Route::get('services/bachelor-parties', BachelorParties::class)->name('bachelor-parties');
Route::get('services/wedding-limo', WeddingLimo::class)->name('wedding-limo');
Route::get('services/prom-limo', PromLimo::class)->name('prom-limo');
Route::get('services/funeral-transportation', FuneralTransportation::class)->name('funeral-transportation');
Route::get('services/sports-events', SportsEvents::class)->name('sports-events');
Route::get('services/special-occasions', SpecialOccasion::class)->name('special-occasions');
Route::get('services/tours-and-sightseeing', ToursAndSightseeing::class)->name('tours-and-sightseeing');
Route::get('services/corporate-transportation', CorporateTransportation::class)->name('corporate-transportation');
Route::get('services/hotel-transportation', HotelTransportation::class)->name('hotel-transportation');
Route::get('services/chauffeur-service', ChauffeurService::class)->name('chauffeur-service');
