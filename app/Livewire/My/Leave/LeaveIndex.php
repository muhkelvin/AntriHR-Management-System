<?php

namespace App\Livewire\My\Leave;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\LeaveRequest;

#[Layout('components.layouts.app')]
class LeaveIndex extends Component
{
    use WithPagination;

    public $status = '';
    public $leave_type_id = '';
    public $start_date = '';
    public $end_date = '';
    public $reason = '';

    public function render()
    {
        $employeeId = auth()->user()->employee->id ?? null;
        
        $requests = collect();
        if ($employeeId) {
            $requests = LeaveRequest::with('leaveType')
                ->where('employee_id', $employeeId)
                ->when($this->status, function($q) {
                    $q->where('status', $this->status);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        }

        $leaveTypes = \App\Models\LeaveType::all();

        return view('livewire.my.leave.leave-index', [
            'requests' => $requests,
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function save()
    {
        $this->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $employeeId = auth()->user()->employee->id ?? null;
        if (!$employeeId) {
            $this->dispatch('notify', message: 'Error: Anda belum terdaftar sebagai karyawan.');
            return;
        }

        $start = \Carbon\Carbon::parse($this->start_date);
        $end = \Carbon\Carbon::parse($this->end_date);
        $totalDays = $start->diffInDays($end) + 1; // Basic calculation, ideally should exclude weekends/holidays

        LeaveRequest::create([
            'employee_id' => $employeeId,
            'leave_type_id' => $this->leave_type_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'total_days' => $totalDays,
            'reason' => $this->reason,
            'status' => 'pending',
        ]);

        $this->reset(['leave_type_id', 'start_date', 'end_date', 'reason']);
        $this->dispatch('close-modal', 'add-leave');
        $this->dispatch('notify', message: 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan!');
    }
}
