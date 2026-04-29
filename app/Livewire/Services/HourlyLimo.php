<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class HourlyLimo extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Premium Hourly Service in Nashville | Luxury Limo & Car Rental Services');
        SEOTools::setDescription('Book professional hourly service in Nashville, including luxury limo service, town car service, and 24-hour car rental. Reliable drivers, affordable pricing, and premium comfort.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.hourly-limo')
            ->layout('app');
    }
}
