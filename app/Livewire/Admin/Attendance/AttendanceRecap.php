<?php

namespace App\Livewire\Admin\Attendance;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class AttendanceRecap extends Component
{
    use WithPagination;

    public $month;
    public $search = '';

    public function mount()
    {
        $this->month = Carbon::now()->format('Y-m');
    }
    
    public function updatingMonth()
    {
        $this->resetPage();
    }

    public function render()
    {
        list($year, $month) = explode('-', $this->month);
        
        $employees = Employee::with(['division'])
            ->when($this->search, function($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);
            
        // For each employee, calculate their attendance stats for the selected month
        $recap = [];
        foreach ($employees as $emp) {
            $stats = Attendance::where('employee_id', $emp->id)
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->get();
                
            $recap[$emp->id] = [
                'present' => $stats->where('status', 'present')->count(),
                'late' => $stats->where('status', 'late')->count(),
                'absent' => $stats->where('status', 'absent')->count(),
            ];
        }

        return view('livewire.admin.attendance.attendance-recap', [
            'employees' => $employees,
            'recap' => $recap,
        ]);
    }
}
