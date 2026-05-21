<?php
namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class AttendanceIndex extends Component
{
    public function render()
    {
        $divisionId = auth()->user()->employee->division_id ?? null;
        $team = collect();
        $attendances = collect();
        
        if ($divisionId) {
            $team = Employee::with('position')
                        ->where('division_id', $divisionId)
                        ->where('id', '!=', auth()->user()->employee->id ?? 0)
                        ->whereHas('user', function($q) {
                            $q->whereIn('role', ['employee']);
                        })
                        ->get();
                        
            $teamIds = $team->pluck('id')->toArray();
                        
            $attendances = Attendance::whereIn('employee_id', $teamIds)
                        ->whereDate('date', Carbon::today()->format('Y-m-d'))
                        ->get()
                        ->keyBy('employee_id');
        }

        return view('livewire.manager.attendance-index', [
            'team' => $team,
            'attendances' => $attendances
        ]);
    }
}
