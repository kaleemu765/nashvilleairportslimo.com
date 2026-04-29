<?php

namespace App\Livewire\Services;

use Livewire\Component;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class ChauffeurService extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Professional Chauffeur Service in Nashville | Luxury & Executive Rides');
        SEOTools::setDescription('Book a reliable chauffeur service in Nashville. Enjoy luxury, executive, and VIP chauffeur service Nashville TN with comfort, safety, and professionalism');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
           
        ]);
    }

    public function render()
    {
        return view('livewire.services.chauffeur-service')
            ->layout('app');
    }
}
