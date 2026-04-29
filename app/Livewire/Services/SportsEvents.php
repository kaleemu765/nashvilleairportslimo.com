<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class SportsEvents extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Premium Sports Events Transportation in Nashville, TN | Nashville Airports Limo');
        SEOTools::setDescription('Book luxury and affordable sports event limo service in Nashville. Reliable stadium transportation, private chauffeurs, and group travel for all games.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.sports-events')
            ->layout('app');
    }
}
