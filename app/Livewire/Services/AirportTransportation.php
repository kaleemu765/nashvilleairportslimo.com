<?php

namespace App\Livewire\Services;

use Livewire\Component;

class AirportTransportation extends Component
{
    public function render()
    {
        return view('livewire.services.airport-transportation')
            ->layout('app');
    }
}
