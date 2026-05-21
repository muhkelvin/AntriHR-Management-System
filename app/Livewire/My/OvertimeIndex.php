<?php

namespace App\Livewire\My;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\OvertimeRequest;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class OvertimeIndex extends Component
{
    use WithPagination;

    public $date;
    public $start_time;
    public $end_time;
    public $reason;

    public function submitOvertime()
    {
        $this->validate([
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'reason' => 'required|string|max:255',
        ]);

        $employeeId = auth()->user()->employee->id ?? null;
        if (!$employeeId) {
            $this->dispatch('notify', message: 'User tidak tertaut ke data karyawan.');
            return;
        }

        $start = Carbon::parse($this->date . ' ' . $this->start_time);
        $end = Carbon::parse($this->date . ' ' . $this->end_time);

        if ($end->lessThanOrEqualTo($start)) {
            // Assume it crosses midnight
            $end->addDay();
        }

        $totalHours = $start->diffInMinutes($end) / 60;

        OvertimeRequest::create([
            'employee_id' => $employeeId,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'total_hours' => round($totalHours, 2),
            'multiplier' => 1.5, // Standard initial multiplier
            'reason' => $this->reason,
            'status' => 'pending',
        ]);

        $this->reset(['date', 'start_time', 'end_time', 'reason']);
        $this->dispatch('close-modal', 'request-overtime');
        $this->dispatch('notify', message: 'Pengajuan lembur berhasil dikirim.');
    }

    public function render()
    {
        $employeeId = auth()->user()->employee->id ?? null;
        $overtimes = collect();

        if ($employeeId) {
            $overtimes = OvertimeRequest::where('employee_id', $employeeId)
                ->orderBy('date', 'desc')
                ->paginate(10);
        }

        return view('livewire.my.overtime-index', [
            'overtimes' => $overtimes
        ]);
    }
}
