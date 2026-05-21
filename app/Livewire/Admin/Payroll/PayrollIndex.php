<?php

namespace App\Livewire\Admin\Payroll;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\PayrollPeriod;

#[Layout('components.layouts.app')]
class PayrollIndex extends Component
{
    use WithPagination;

    public $month = '';
    public $start_date = '';
    public $end_date = '';

    public function mount()
    {
        $this->month = date('Y-m');
        $this->start_date = date('Y-m-26', strtotime('-1 month'));
        $this->end_date = date('Y-m-25');
    }

    public function generate()
    {
        $this->validate([
            'month' => 'required|date_format:Y-m',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $year = (int) substr($this->month, 0, 4);
        $month = (int) substr($this->month, 5, 2);

        // Check if period already exists
        $existing = PayrollPeriod::where('month', $month)->where('year', $year)->first();
        if ($existing) {
            $this->dispatch('notify', message: 'Error: Periode payroll untuk bulan ini sudah ada.');
            return;
        }

        $period = PayrollPeriod::create([
            'company_id' => \App\Models\Company::first()?->id ?? 1,
            'month' => $month,
            'year' => $year,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => 'processing',
        ]);

        $employees = \App\Models\Employee::with(['salaries.components.salaryComponent'])
                        ->where('status', 'active')->get();

        $totalPayrollAmount = 0;

        foreach ($employees as $emp) {
            $salaryConfig = $emp->salaries()->latest('effective_date')->first();
            if (!$salaryConfig) continue;

            $baseSalary = $salaryConfig->base_salary;
            $allowances = 0;
            $deductions = 0;
            
            // Attendance calculations
            $attendances = \App\Models\Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', [$this->start_date, $this->end_date])
                ->get();
            
            $presentDays = $attendances->where('status', 'present')->count();
            $lateDays = $attendances->where('status', 'late')->count();
            $absentDays = $attendances->where('status', 'absent')->count();
            
            $lateDeduction = $lateDays * 15000; // Example: Rp 15.000 penalty per late
            
            // Overtime calculation
            $overtimes = \App\Models\OvertimeRequest::where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->whereBetween('date', [$this->start_date, $this->end_date])
                ->get();
                
            $overtimeHours = $overtimes->sum('total_hours');
            $overtimePay = $overtimeHours * 25000; // Example: Rp 25.000 per hour
            
            // Build Payroll Record
            $payroll = \App\Models\Payroll::create([
                'payroll_period_id' => $period->id,
                'employee_id' => $emp->id,
                'base_salary' => $baseSalary,
                'total_allowances' => 0,
                'total_deductions' => 0,
                'gross_salary' => 0,
                'pph21_amount' => 0,
                'bpjs_health_employee' => 0,
                'bpjs_employment_employee' => 0,
                'bpjs_health_company' => 0,
                'bpjs_employment_company' => 0,
                'net_salary' => 0,
                'working_days' => 22,
                'present_days' => $presentDays + $lateDays,
                'absent_days' => $absentDays,
                'late_deduction' => $lateDeduction,
                'overtime_pay' => $overtimePay,
            ]);

            // Save details for base, late, overtime
            if ($lateDeduction > 0) {
                \App\Models\PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'description' => 'Potongan Keterlambatan (' . $lateDays . ' hari)',
                    'amount' => $lateDeduction,
                    'type' => 'deduction'
                ]);
                $deductions += $lateDeduction;
            }
            if ($overtimePay > 0) {
                \App\Models\PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'description' => 'Upah Lembur (' . $overtimeHours . ' jam)',
                    'amount' => $overtimePay,
                    'type' => 'allowance'
                ]);
                $allowances += $overtimePay;
            }

            // Salary Components
            foreach ($salaryConfig->components as $empComp) {
                $compMaster = $empComp->salaryComponent;
                $isDeduction = (stripos($compMaster->type, '-') !== false || stripos($compMaster->name, 'potongan') !== false);
                $type = $isDeduction ? 'deduction' : 'allowance';
                
                \App\Models\PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'salary_component_id' => $compMaster->id,
                    'description' => $compMaster->name,
                    'amount' => $empComp->amount,
                    'type' => $type
                ]);

                if ($isDeduction) {
                    $deductions += $empComp->amount;
                } else {
                    $allowances += $empComp->amount;
                }
            }

            $grossSalary = $baseSalary + $allowances;
            $netSalary = $grossSalary - $deductions;
            
            $payroll->update([
                'total_allowances' => $allowances,
                'total_deductions' => $deductions,
                'gross_salary' => $grossSalary,
                'net_salary' => $netSalary,
            ]);

            $totalPayrollAmount += $netSalary;
        }

        $period->update([
            'status' => 'finalized'
        ]);

        $this->dispatch('close-modal', 'generate-payroll');
        $this->dispatch('notify', message: 'Kalkulasi Payroll berhasil diselesaikan secara otomatis!');
    }

    public function render()
    {
        $periods = PayrollPeriod::orderBy('start_date', 'desc')->paginate(10);
        
        $activePeriod = PayrollPeriod::where('status', 'draft')->orWhere('status', 'processing')->first();
        
        return view('livewire.admin.payroll.payroll-index', [
            'periods' => $periods,
            'activePeriod' => $activePeriod
        ]);
    }
}
