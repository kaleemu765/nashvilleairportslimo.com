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
        SEOTools::setTitle('Atlanta Airport Limo Service – Luxury Rides, 24/7 Pickup | ATL Airports Limo');
        SEOTools::setDescription('Book a luxury Atlanta airport limo with sedans, SUVs, and buses. 24/7 service, on-time pickup, covering 40+ miles. Call now!');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'Atlanta limo services',
            'limo services atlanta',
            'airport transfer atlanta',
            'limo atlanta',
            'atlanta limo',
            'luxury car service atlanta',
            'best limo near me',
            'airport transfer near me',
            'Luxury Airport Limo Service',
            'Airport Transfers in Atlanta, GA,',
        ]);
    }

    public function render()
    {
        return view('livewire.services')->layout('app');
    }
}
