<?php

namespace App\Livewire;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\SEOTools;
use Livewire\Component;

class Home extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Limo Service Nashville TN | 24/7 Chauffeur & Executive Car Service');
        SEOTools::setDescription('Top rated limo service in Nashville, TN offering 24/7 chauffeur and executive car service. Luxury vehicles, professional drivers, airport transfers & corporate travel.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'Nashville limo services',
            'limo services nashville',
            'airport transfer nashville',
            'limo nashville',
            'nashville limo',
            'luxury car service nashville',
            'best limo near me',
            'airport transfer near me',
            'Luxury Airport Limo Service',
            'Airport Transfers in Nashville, TN',
        ]);
    }

    public function render()
    {
        return view('livewire.home')->layout('app');
    }
}


