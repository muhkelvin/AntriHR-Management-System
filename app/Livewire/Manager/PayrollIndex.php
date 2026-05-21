<?php
namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\Payroll;

#[Layout('components.layouts.app')]
class PayrollIndex extends Component
{
    public function render()
    {
        $divisionId = auth()->user()->employee->division_id ?? null;
        $team = collect();
        $payrolls = collect();
        
        if ($divisionId) {
            $team = Employee::with('position')
                        ->where('division_id', $divisionId)
                        ->where('id', '!=', auth()->user()->employee->id ?? 0)
                        ->whereHas('user', function($q) {
                            $q->whereIn('role', ['employee']);
                        })
                        ->get();
                        
            $teamIds = $team->pluck('id')->toArray();
                        
            // Ambil payroll terbaru untuk setiap anggota tim
            $payrolls = Payroll::with('payrollPeriod')
                        ->whereIn('employee_id', $teamIds)
                        ->orderBy('id', 'desc')
                        ->get()
                        ->groupBy('employee_id')
                        ->map(function($group) {
                            return $group->first(); // Ambil yang paling baru (karena sudah desc)
                        });
        }

        return view('livewire.manager.payroll-index', [
            'team' => $team,
            'payrolls' => $payrolls
        ]);
    }
}
