<?php

namespace App\Livewire\Blogs;

use Livewire\Component;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class SmyrnaAirportLimo extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Smyrna Airport Limo Service: Luxury Rides to and from MQY');
        SEOTools::setDescription('Need a reliable limo service to Smyrna Airport (MQY)? Nashville Airports Limo offers professional, on-time luxury transportation for private and charter travelers. Book your Smyrna Airport transfer today.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'Smyrna airport limo',
            'Smyrna TN airport car service',
            'Smyrna to Nashville airport limo',
            'MQY airport transfer',
            'Smyrna limo to BNA',
            'luxury car service Smyrna Tennessee',
            'Smyrna Nashville chauffeur',
            'limo to Smyrna airport',
            'Smyrna airport transportation',
        ]);
    }

    public function render()
    {
        return view('livewire.blogs.smyrna-airport-limo')->layout('app');
    }
}
