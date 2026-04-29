<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class CorporateTransportation extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Reliable Corporate Transportation Services for Professional Business Travel');
        SEOTools::setDescription('Book premium corporate transportation services for business travel. Enjoy reliable, comfortable, and professional executive rides tailored for corporate needs.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.corporate-transportation')
            ->layout('app');
    }
}
