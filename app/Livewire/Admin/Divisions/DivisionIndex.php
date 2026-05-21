<?php

namespace App\Livewire\Admin\Divisions;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Division;

#[Layout('components.layouts.app')]
class DivisionIndex extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form property
    public $name = '';
    public $edit_id = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $divisions = Division::withCount('positions')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.divisions.division-index', [
            'divisions' => $divisions,
        ]);
    }

    public function edit($id)
    {
        $division = Division::findOrFail($id);
        $this->edit_id = $division->id;
        $this->name = $division->name;
        
        $this->dispatch('open-modal', 'add-division');
    }

    public function delete($id)
    {
        Division::destroy($id);
        $this->dispatch('notify', message: 'Divisi berhasil dihapus!');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:divisions,name,' . $this->edit_id,
        ]);

        if ($this->edit_id) {
            $division = Division::findOrFail($this->edit_id);
            $division->update(['name' => $this->name]);
            $message = 'Divisi berhasil diperbarui!';
        } else {
            Division::create([
                'company_id' => \App\Models\Company::first()?->id ?? 1,
                'name' => $this->name
            ]);
            $message = 'Divisi berhasil ditambahkan!';
        }

        $this->reset(['name', 'edit_id']);
        
        $this->dispatch('close-modal', 'add-division');
        $this->dispatch('notify', message: $message);
    }
}
