<?php

namespace App\Livewire\Admin\Shifts;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Shift;

#[Layout('components.layouts.app')]
class ShiftIndex extends Component
{
    use WithPagination;

    public $name = '';
    public $start_time = '';
    public $end_time = '';

    public function render()
    {
        $shifts = Shift::paginate(10);

        return view('livewire.admin.shifts.shift-index', [
            'shifts' => $shifts,
        ]);
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        Shift::create([
            'company_id' => \App\Models\Company::first()?->id ?? 1,
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        $this->reset(['name', 'start_time', 'end_time']);
        $this->dispatch('close-modal', 'add-shift');
        $this->dispatch('notify', message: 'Jadwal shift berhasil ditambahkan!');
    }
}
