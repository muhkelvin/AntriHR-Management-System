<?php

namespace App\Livewire\My;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\PayrollDetail;

#[Layout('components.layouts.app')]
class PayslipIndex extends Component
{
    public function render()
    {
        $employeeId = auth()->user()->employee->id ?? null;
        
        $payslips = collect();
        if ($employeeId) {
            $payslips = \App\Models\Payroll::with('payrollPeriod')
                        ->where('employee_id', $employeeId)
                        ->orderBy('id', 'desc')
                        ->get();
        }

        return view('livewire.my.payslip-index', [
            'payslips' => $payslips,
        ]);
    }
}
