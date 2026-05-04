<?php

namespace App\Livewire\Blogs;

use Livewire\Component;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class ClarksvilleRegionalAirport extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Clarksville Regional Airport Limo Service: Your Guide to Luxury Airport Transfers from Clarksville, TN');
        SEOTools::setDescription('Looking for reliable limo service near Clarksville Regional Airport? Nashville Airports Limo offers luxury transfers from Clarksville, TN to BNA and back, 24/7, flat-rate pricing. Book today.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'Clarksville Regional Airport limo service',
            'Clarksville TN airport car service',
            'Clarksville to Nashville airport limo',
            'CKV airport transfer',
            'Fort Campbell airport transportation',
            'Clarksville limo to BNA',
            'luxury car service Clarksville Tennessee',
            'Clarksville Nashville chauffeur',
        ]);
    }

    public function render()
    {
        return view('livewire.blogs.clarksville-regional-airport')->layout('app');
    }
}
