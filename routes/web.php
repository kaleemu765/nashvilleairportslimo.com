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

Route::get('/', Home::class)->name('home');
Route::get('about-us', About::class)->name('about-us');
Route::get('book-online', Book::class)->name('book-online');
Route::get('our-services', Services::class)->name('our-services');
Route::get('our-fleet', Fleet::class)->name('our-fleet');
Route::get('blogs', Blogs::class)->name('blogs');
Route::get('contact-us', Contact::class)->name('contact-us');

// Services
Route::get('airport-transportation', AirportTransportation::class)->name('airport-transportation');