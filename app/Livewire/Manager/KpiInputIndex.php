<?php

namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;

#[Layout('components.layouts.app')]
class KpiInputIndex extends Component
{
    public $kpi_target = [];
    public $kpi_quality = [];
    public $kpi_attitude = [];
    public $kpi_notes = [];

    public function render()
    {
        $divisionId = auth()->user()->employee->division_id ?? null;
        
        $team = collect();
        if ($divisionId) {
            $team = Employee::with(['position', 'user'])
                        ->where('division_id', $divisionId)
                        ->where('id', '!=', auth()->user()->employee->id ?? 0)
                        ->whereHas('user', function($q) {
                            $q->whereIn('role', ['employee', 'manager']);
                        })
                        ->get();
        }

        return view('livewire.manager.kpi-input-index', [
            'team' => $team,
        ]);
    }

    public function saveKpi($employeeId)
    {
        $target = (float)($this->kpi_target[$employeeId] ?? 0);
        $quality = (float)($this->kpi_quality[$employeeId] ?? 0);
        $attitude = (float)($this->kpi_attitude[$employeeId] ?? 0);
        $notes = (string)($this->kpi_notes[$employeeId] ?? '');

        $totalScore = ($target + $quality + $attitude) / 3;

        $grade = 'E';
        if ($totalScore >= 90) $grade = 'A';
        elseif ($totalScore >= 80) $grade = 'B';
        elseif ($totalScore >= 70) $grade = 'C';
        elseif ($totalScore >= 60) $grade = 'D';

        \App\Models\PerformanceReview::updateOrCreate(
            [
                'employee_id' => $employeeId,
                'kpi_period_id' => 1, // Assuming period 1 for now
            ],
            [
                'reviewer_id' => auth()->id(),
                'total_score' => $totalScore,
                'grade' => $grade,
                'notes' => $notes,
                'status' => 'submitted',
            ]
        );

        $this->dispatch('close-modal', 'input-kpi-'.$employeeId);
        $this->dispatch('notify', message: 'Nilai KPI berhasil disimpan!');
    }
}
