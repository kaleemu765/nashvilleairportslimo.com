<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class HotelTransportation extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Premium Hotel Transportation Service in Nashville | Luxury Limo Transfers');
        SEOTools::setDescription('Book reliable hotel transportation service in Nashville with luxury limo options. Enjoy airport to hotel limo Nashville, chauffeur service, and seamless hotel transfers.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.hotel-transportation')
            ->layout('app');
    }
}
