<?php

namespace App\Livewire\Admin\Attendance;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Attendance;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class AttendanceIndex extends Component
{
    use WithPagination;

    public $date;

    public function mount()
    {
        $this->date = Carbon::today()->format('Y-m-d');
    }

    public function updatingDate()
    {
        $this->resetPage();
    }

    public function render()
    {
        $queryDate = Carbon::parse($this->date);

        $attendances = Attendance::with(['employee.division'])
            ->whereDate('date', $queryDate)
            ->orderBy('clock_in_time', 'desc')
            ->paginate(15);

        // Calculate summary
        $totalPresent = Attendance::whereDate('date', $queryDate)->where('status', 'present')->count();
        $totalLate = Attendance::whereDate('date', $queryDate)->where('status', 'late')->count();
        $totalAbsent = Attendance::whereDate('date', $queryDate)->where('status', 'absent')->count();

        return view('livewire.admin.attendance.attendance-index', [
            'attendances' => $attendances,
            'totalPresent' => $totalPresent,
            'totalLate' => $totalLate,
            'totalAbsent' => $totalAbsent,
        ]);
    }
}
