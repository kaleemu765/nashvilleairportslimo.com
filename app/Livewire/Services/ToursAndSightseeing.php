<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class ToursAndSightseeing extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Luxury Tours & Sightseeing Limo Service in Nashville | VIP City Tours');
        SEOTools::setDescription('Explore Nashville in style with our luxury tours & sightseeing limo service. Book a VIP city tour limo in Nashville TN for комфорт, elegance, and unforgettable experiences.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.tours-and-sightseeing')
            ->layout('app');
    }
}
