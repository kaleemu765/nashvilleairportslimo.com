<?php

namespace App\Livewire\Blogs;

use Livewire\Component;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class NashvilleInternationalAirport extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('Nashville International Airport (BNA) Limo Service: Everything You Need to Know');
        SEOTools::setDescription('Looking for reliable limo service to Nashville International Airport (BNA)? Discover how Nashville Airports Limo makes every ride stress-free, luxurious, and on time. Book your BNA transfer today.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'BNA airport limo',
            'Nashville International Airport limo',
            'BNA to Nashville airport limo',
            'BNA airport transfer',
            'BNA limo to BNA',
            'luxury car service BNA Tennessee',
            'BNA Nashville chauffeur',
            'limo to BNA airport',
            'BNA airport transportation',
        ]);
    }

    public function render()
    {
        return view('livewire.blogs.nashville-international-airport')->layout('app');
    }
}
