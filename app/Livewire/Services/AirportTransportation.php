<?php

namespace App\Livewire\Services;

use Livewire\Component;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class AirportTransportation extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Premium Airport Transportation in Nashville | Reliable & Affordable Limo Services');
        SEOTools::setDescription('Book reliable and affordable airport transportation in Nashville. Enjoy luxury rides, 24/7 airport transfers, and professional limo service to BNA. Safe, on-time, and comfortable travel guaranteed.
');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }
    public function render()
    {
        return view('livewire.services.airport-transportation')
            ->layout('app');
    }
}


