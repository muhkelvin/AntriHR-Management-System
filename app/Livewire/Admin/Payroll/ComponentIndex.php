<?php

namespace App\Livewire\Admin\Payroll;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\SalaryComponent;

#[Layout('components.layouts.app')]
class ComponentIndex extends Component
{
    use WithPagination;

    public $name = '';
    public $type = 'fixed_allowance'; 
    public $is_taxable = false;
    public $edit_id = null;

    public function render()
    {
        $components = SalaryComponent::orderBy('type')->paginate(10);
        return view('livewire.admin.payroll.component-index', [
            'components' => $components,
        ]);
    }

    public function edit($id)
    {
        $component = SalaryComponent::findOrFail($id);
        $this->edit_id = $component->id;
        $this->name = $component->name;
        $this->type = $component->type;
        $this->is_taxable = (bool) $component->is_taxable;
        
        $this->dispatch('open-modal', 'add-component');
    }

    public function delete($id)
    {
        SalaryComponent::destroy($id);
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed_allowance,variable_allowance,deduction',
        ]);

        if ($this->edit_id) {
            SalaryComponent::findOrFail($this->edit_id)->update([
                'name' => $this->name,
                'code' => \Illuminate\Support\Str::slug($this->name),
                'type' => $this->type,
                'is_taxable' => $this->is_taxable,
            ]);
        } else {
            SalaryComponent::create([
                'company_id' => \App\Models\Company::first()?->id ?? 1,
                'name' => $this->name,
                'code' => \Illuminate\Support\Str::slug($this->name),
                'type' => $this->type,
                'is_taxable' => $this->is_taxable,
            ]);
        }

        $this->reset(['name', 'type', 'is_taxable', 'edit_id']);
        $this->dispatch('close-modal', 'add-component');
    }
}
