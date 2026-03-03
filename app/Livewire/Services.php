<?php

namespace App\Livewire;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\SEOTools;
use Livewire\Component;

class Services extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Nashville Airport Limo Service - Luxury Rides, 24/7 Pickup | Nashville Airports Limo');
        SEOTools::setDescription('Book a luxury Nashville airport limo with sedans, SUVs, and buses. 24/7 service, on-time pickup, and professional chauffeurs across Middle Tennessee. Call now!');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'Nashville limo services',
            'limo services nashville',
            'airport transfer nashville',
            'limo nashville',
            'nashville limo',
            'luxury car service nashville',
            'best limo near me',
            'airport transfer near me',
            'Luxury Airport Limo Service',
            'Airport Transfers in Nashville, TN',
        ]);
    }

    public function render()
    {
        return view('livewire.services')->layout('app');
    }
}


