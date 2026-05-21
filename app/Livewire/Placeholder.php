<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class Placeholder extends Component
{
    public $pageName;

    public function mount($pageName = 'Halaman')
    {
        $this->pageName = $pageName;
    }

    public function render()
    {
        return view('livewire.placeholder');
    }
}
