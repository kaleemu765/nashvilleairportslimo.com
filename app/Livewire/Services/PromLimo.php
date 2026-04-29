<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class PromLimo extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Prom Limo Services in Nashville | Nashville Airport Limo');
        SEOTools::setDescription('Book prom limo services in Nashville with Nashville Airport Limo. Luxury vehicles, safe rides, and professional chauffeurs for an unforgettable prom night.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.prom-limo')
            ->layout('app');
    }
}
