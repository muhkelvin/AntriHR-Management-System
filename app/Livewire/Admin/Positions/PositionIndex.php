<?php

namespace App\Livewire\Admin\Positions;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Position;
use App\Models\Division;

#[Layout('components.layouts.app')]
class PositionIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $division_id = '';
    public $edit_id = null;

    public function render()
    {
        $positions = Position::with('division')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);
            
        $divisions = Division::orderBy('name')->get();

        return view('livewire.admin.positions.position-index', [
            'positions' => $positions,
            'divisions' => $divisions,
        ]);
    }

    public function edit($id)
    {
        $position = Position::findOrFail($id);
        $this->edit_id = $position->id;
        $this->name = $position->name;
        $this->division_id = $position->division_id;
        
        $this->dispatch('open-modal', 'add-position');
    }

    public function delete($id)
    {
        Position::destroy($id);
        $this->dispatch('notify', message: 'Jabatan berhasil dihapus!');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
        ]);

        if ($this->edit_id) {
            Position::findOrFail($this->edit_id)->update([
                'name' => $this->name,
                'division_id' => $this->division_id,
            ]);
            $message = 'Jabatan berhasil diperbarui!';
        } else {
            Position::create([
                'company_id' => \App\Models\Company::first()?->id ?? 1,
                'name' => $this->name,
                'division_id' => $this->division_id,
            ]);
            $message = 'Jabatan berhasil ditambahkan!';
        }

        $this->reset(['name', 'division_id', 'edit_id']);
        
        $this->dispatch('close-modal', 'add-position');
        $this->dispatch('notify', message: $message);
    }
}
