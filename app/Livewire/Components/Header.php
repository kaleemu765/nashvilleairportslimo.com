<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Header extends Component
{
    public $currentRoute;

    public function render()
    {
        $this->currentRoute = request()->route() ? request()->route()->getName() : '';
        return view('livewire.components.header');
    }
}
