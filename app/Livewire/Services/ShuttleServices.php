<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class ShuttleServices extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Reliable Shuttle Services in Nashville | Affordable Airport Shuttle & Limo Service');
        SEOTools::setDescription('Book professional shuttle services in Nashville, including airport shuttle service, meet and greet, and affordable airport transportation. Safe, reliable, and available 24/7.
');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.shuttle-services')
            ->layout('app');
    }
}
