<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        // Mock data or real data depending on seeders
        $totalEmployees = Employee::where('status', 'active')->count();
        $todayAttendance = Attendance::where('date', Carbon::today())->count();
        $onLeave = LeaveRequest::where('status', 'approved')
                    ->whereDate('start_date', '<=', Carbon::today())
                    ->whereDate('end_date', '>=', Carbon::today())
                    ->count();
        $contractsExpiring = Employee::whereHas('contracts', function($q) {
            $q->whereBetween('end_date', [Carbon::today(), Carbon::today()->addDays(30)]);
        })->count();

        // Dummy data for charts
        $attendanceChartData = [95, 96, 92, 98, 97, 85, 94]; // Last 7 days

        return view('livewire.dashboard', [
            'totalEmployees' => $totalEmployees,
            'todayAttendance' => $todayAttendance,
            'onLeave' => $onLeave,
            'contractsExpiring' => $contractsExpiring,
            'attendanceChartData' => $attendanceChartData,
        ]);
    }
}
