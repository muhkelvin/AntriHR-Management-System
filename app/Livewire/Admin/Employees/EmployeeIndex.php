<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Employee;
use App\Models\Division;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
class EmployeeIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $division_id = '';
    
    // Form properties
    public $nik = '';
    public $full_name = '';
    public $email = '';
    public $role = 'employee';

    protected $queryString = ['search', 'status', 'division_id'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        session()->flash('message', 'Data karyawan berhasil dihapus (soft delete).');
    }

    public function render()
    {
        $employees = Employee::with(['division', 'position', 'user'])
            ->when($this->search, function($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                      ->orWhere('nik', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->status, function($query) {
                $query->where('status', $this->status);
            })
            ->when($this->division_id, function($query) {
                $query->where('division_id', $this->division_id);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        $divisions = Division::all();

        return view('livewire.admin.employees.employee-index', [
            'employees' => $employees,
            'divisions' => $divisions,
        ]);
    }

    public function save()
    {
        $this->validate([
            'nik' => 'required|string|unique:employees,nik',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:super_admin,hr_manager,manager,employee',
        ]);

        DB::transaction(function () {
            // 1. Create User Account (Default password is 'password')
            $user = User::create([
                'name' => $this->full_name,
                'email' => $this->email,
                'password' => Hash::make('password'),
                'role' => $this->role,
            ]);

            // 2. Create Employee Profile
            Employee::create([
                'user_id' => $user->id,
                'company_id' => \App\Models\Company::first()?->id ?? 1,
                'division_id' => \App\Models\Division::first()?->id ?? 1,
                'position_id' => \App\Models\Position::first()?->id ?? 1,
                'nik' => $this->nik,
                'full_name' => $this->full_name,
                'email' => $this->email,
                'gender' => 'male',
                'status' => 'active',
                'join_date' => now(),
            ]);
        });

        $this->reset(['nik', 'full_name', 'email', 'role']);
        
        $this->dispatch('close-modal', 'add-employee');
        $this->dispatch('notify', message: 'Karyawan berhasil ditambahkan!');
    }
}
