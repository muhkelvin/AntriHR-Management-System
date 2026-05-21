<?php
namespace App\Livewire\My;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class ScheduleIndex extends Component
{
    public function render()
    {
        $employee = auth()->user()->employee;
        $schedules = collect();
        
        if ($employee) {
            $schedules = $employee->schedules()
                ->with('shift')
                ->whereDate('date', '>=', now()->startOfWeek())
                ->orderBy('date', 'asc')
                ->get();
        }

        return view('livewire.my.schedule-index', [
            'schedules' => $schedules
        ]);
    }
}
