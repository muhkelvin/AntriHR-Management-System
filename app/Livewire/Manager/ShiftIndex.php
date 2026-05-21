<?php
namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;

#[Layout('components.layouts.app')]
class ShiftIndex extends Component
{
    public function render()
    {
        $divisionId = auth()->user()->employee->division_id ?? null;
        $team = collect();
        
        if ($divisionId) {
            $team = Employee::with(['position', 'schedules' => function($q) {
                $q->with('shift')->whereDate('date', '>=', now())->orderBy('date')->take(5);
            }])
            ->where('division_id', $divisionId)
            ->where('id', '!=', auth()->user()->employee->id ?? 0)
            ->whereHas('user', function($q) {
                $q->whereIn('role', ['employee']);
            })
            ->get();
        }

        return view('livewire.manager.shift-index', [
            'team' => $team
        ]);
    }
}
