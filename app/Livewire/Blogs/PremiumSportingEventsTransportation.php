<?php

namespace App\Livewire\Blogs;

use Livewire\Component;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

class PremiumSportingEventsTransportation extends Component
{
    public function mount()
    {
        // Set SEO attributes
        SEOTools::setTitle('How to Book the Best Sporting Events Transportation Service for FIFA World Cup 2026 Matches in Atlanta?');
        SEOTools::setDescription('Discover how to book a reliable sporting events transportation service for FIFA World Cup 2026 in Atlanta. Learn about limo, group, and luxury game-day transport options for stress-free stadium travel.');
        SEOMeta::addMeta('robots', 'index, follow', 'name');
        SEOMeta::addKeyword([
            'sporting events transportation',
            'FIFA World Cup 2026 Atlanta',
            'luxury car service BNA Tennessee',
            'luxury car service for sports games in Nashville',
            'limo service to sporting events in Nashville',
            'luxury game-day transport',
        ]);
    }

    public function render()
    {
        return view('livewire.blogs.premium-sporting-events-transportation')->layout('app');
    }
}
