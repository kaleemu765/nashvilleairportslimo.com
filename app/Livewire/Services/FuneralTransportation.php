<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class FuneralTransportation extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Compassionate Funeral Transportation Services in Nashville, TN');
        SEOTools::setDescription('Book reliable and affordable funeral transportation in Nashville, TN. Professional limo service for funeral processions, same-day arrangements, and dignified travel.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            
        ]);
    }

    public function render()
    {
        return view('livewire.services.funeral-transportation')
            ->layout('app');
    }
}   
