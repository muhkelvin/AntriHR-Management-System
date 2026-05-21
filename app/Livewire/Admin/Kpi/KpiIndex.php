<?php

namespace App\Livewire\Admin\Kpi;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\KpiPeriod;

#[Layout('components.layouts.app')]
class KpiIndex extends Component
{
    use WithPagination;

    public function render()
    {
        $periods = KpiPeriod::orderBy('start_date', 'desc')->paginate(10);
        return view('livewire.admin.kpi.kpi-index', [
            'periods' => $periods,
        ]);
    }
}
