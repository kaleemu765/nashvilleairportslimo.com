<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class WeddingLimo extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Wedding Limo Services in Nashville | Nashville Airport Limo');
        SEOTools::setDescription('Make your big day special with wedding limo services in Nashville. Nashville Airport Limo offers luxury vehicles, professional chauffeurs, and elegant transportation.
');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.wedding-limo')
            ->layout('app');
    }
}
