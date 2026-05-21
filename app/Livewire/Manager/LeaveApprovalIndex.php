<?php

namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\LeaveRequest;

#[Layout('components.layouts.app')]
class LeaveApprovalIndex extends Component
{
    use WithPagination;

    public function render()
    {
        $divisionId = auth()->user()->employee->division_id ?? null;
        
        $requests = collect();
        if ($divisionId) {
            $requests = LeaveRequest::with(['employee', 'leaveType'])
                ->whereHas('employee', function($q) use ($divisionId) {
                    $q->where('division_id', $divisionId);
                })
                ->where('status', 'pending')
                ->orderBy('created_at', 'asc')
                ->paginate(10);
        }

        return view('livewire.manager.leave-approval-index', [
            'requests' => $requests,
        ]);
    }

    public function approve($id)
    {
        $request = LeaveRequest::findOrFail($id);
        $request->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        $this->dispatch('notify', message: 'Cuti berhasil disetujui.');
    }

    public function reject($id)
    {
        $request = LeaveRequest::findOrFail($id);
        $request->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => 'Ditolak oleh manager.',
        ]);
        $this->dispatch('notify', message: 'Cuti telah ditolak.');
    }
}
