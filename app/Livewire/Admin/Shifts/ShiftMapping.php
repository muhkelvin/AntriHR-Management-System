<?php

namespace App\Livewire\Admin\Shifts;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\EmployeeSchedule;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class ShiftMapping extends Component
{
    public $date;
    public $search = '';

    public function mount()
    {
        $this->date = Carbon::tomorrow()->format('Y-m-d');
    }

    public function updateShift($employeeId, $shiftId)
    {
        if (empty($shiftId)) {
            // Delete schedule if unset
            EmployeeSchedule::where('employee_id', $employeeId)
                ->where('date', $this->date)
                ->delete();
        } else {
            // Update or create
            $existing = EmployeeSchedule::where('employee_id', $employeeId)->where('date', $this->date)->first();
            if ($existing) {
                $existing->update(['shift_id' => $shiftId, 'is_dayoff' => false]);
            } else {
                EmployeeSchedule::create([
                    'employee_id' => $employeeId,
                    'date' => $this->date,
                    'shift_id' => $shiftId,
                    'is_dayoff' => false
                ]);
            }
        }
        
        $this->dispatch('notify', message: 'Jadwal shift berhasil diperbarui.');
    }
    
    public function setDayOff($employeeId)
    {
        $existing = EmployeeSchedule::where('employee_id', $employeeId)->where('date', $this->date)->first();
        
        if ($existing) {
            $existing->update(['is_dayoff' => true]);
        } else {
            // If they don't have a schedule, assign a default shift ID to satisfy DB constraint
            $defaultShift = Shift::first();
            if ($defaultShift) {
                EmployeeSchedule::create([
                    'employee_id' => $employeeId,
                    'date' => $this->date,
                    'shift_id' => $defaultShift->id,
                    'is_dayoff' => true
                ]);
            }
        }
        $this->dispatch('notify', message: 'Karyawan diatur Libur (Day-off).');
    }

    public function render()
    {
        $shifts = Shift::all();
        
        $employees = Employee::with(['schedules' => function($q) {
                $q->where('date', $this->date);
            }, 'division'])
            ->when($this->search, function($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%');
            })
            ->get();

        return view('livewire.admin.shifts.shift-mapping', [
            'employees' => $employees,
            'shifts' => $shifts,
        ]);
    }
}
