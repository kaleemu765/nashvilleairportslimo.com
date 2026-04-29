<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class BachelorParties extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Bachelor Parties Transportation in Nashville: Luxury Limo & Party Bus Rental');
        SEOTools::setDescription('Book the best bachelor parties limousine service in Nashville. Luxury party buses, limo rentals, and reliable bachelor party transportation in Nashville TN for unforgettable nights.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.bachelor-parties')
            ->layout('app');
    }
}
