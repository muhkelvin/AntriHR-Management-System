<?php

namespace App\Livewire\My;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;

#[Layout('components.layouts.app')]
class ProfileIndex extends Component
{
    public function render()
    {
        $user = auth()->user()->load('employee.division', 'employee.position');
        
        return view('livewire.my.profile-index', [
            'user' => $user,
        ]);
    }
}
