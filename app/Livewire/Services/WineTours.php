<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class WineTours extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Wine Tours Limo Services in Nashville | Nashville Airport Limo');
        SEOTools::setDescription('Enjoy premium wine tours limo services in Nashville. Nashville Airport Limo offers luxury transportation for winery tours, private groups, and unforgettable experiences.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.wine-tours')
            ->layout('app');
    }
}