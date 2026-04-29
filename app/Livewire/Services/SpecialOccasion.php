<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class SpecialOccasion extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle(' Luxury Special Occasion Limo Service in Nashville, TN | Nashville Airports Limo');
        SEOTools::setDescription('Book a luxury and affordable special occasion limo in Nashville, TN. Perfect for proms, parties, celebrations, and VIP events with professional chauffeurs.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.special-occasion')
            ->layout('app');
    }
}
