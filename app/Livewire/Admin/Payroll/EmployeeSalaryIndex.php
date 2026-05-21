<?php

namespace App\Livewire\Admin\Payroll;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\SalaryComponent;
use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryComponent;

#[Layout('components.layouts.app')]
class EmployeeSalaryIndex extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form properties
    public $employee_id;
    public $employee_name;
    public $base_salary = 0;
    public $component_amounts = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editSalary($employeeId)
    {
        $this->employee_id = $employeeId;
        
        $employee = Employee::findOrFail($employeeId);
        $this->employee_name = $employee->full_name;
        $salary = $employee->salaries()->latest('effective_date')->first();
        
        $this->base_salary = $salary ? (float) $salary->base_salary : 0;
        
        $this->component_amounts = [];
        
        // Fetch all active components
        $components = SalaryComponent::where('is_active', true)->get();
        
        foreach ($components as $comp) {
            $amount = 0;
            if ($salary) {
                $empComp = $salary->components()->where('salary_component_id', $comp->id)->first();
                if ($empComp) {
                    $amount = (float) $empComp->amount;
                }
            }
            $this->component_amounts[$comp->id] = $amount;
        }

        $this->dispatch('open-modal', 'edit-salary');
    }

    public function save()
    {
        $this->validate([
            'base_salary' => 'required|numeric|min:0',
        ]);

        // Create new salary record (history)
        $salary = EmployeeSalary::create([
            'employee_id' => $this->employee_id,
            'base_salary' => $this->base_salary,
            'effective_date' => now(),
            'created_by' => auth()->id(),
        ]);

        foreach ($this->component_amounts as $compId => $amount) {
            if ($amount > 0) {
                EmployeeSalaryComponent::create([
                    'employee_salary_id' => $salary->id,
                    'salary_component_id' => $compId,
                    'amount' => $amount,
                ]);
            }
        }

        $this->dispatch('close-modal', 'edit-salary');
        $this->dispatch('notify', message: 'Data Gaji Karyawan berhasil diperbarui!');
    }

    public function render()
    {
        $employees = Employee::with(['position', 'salaries' => function($q) {
                $q->latest('effective_date');
            }])
            ->when($this->search, function($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                      ->orWhere('nik', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);
            
        $salaryComponents = SalaryComponent::where('is_active', true)->get();

        return view('livewire.admin.payroll.employee-salary-index', [
            'employees' => $employees,
            'salaryComponents' => $salaryComponents,
        ]);
    }
}
