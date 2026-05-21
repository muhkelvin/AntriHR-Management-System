<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeKpi extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'kpi_period_id',
        'kpi_template_id',
        'title',
        'description',
        'weight_percent',
        'target_value',
        'actual_value',
        'score',
        'unit',
    ];

    protected $casts = [
        'weight_percent' => 'decimal:2',
        'target_value' => 'decimal:2',
        'actual_value' => 'decimal:2',
        'score' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function kpiPeriod()
    {
        return $this->belongsTo(KpiPeriod::class);
    }

    public function kpiTemplate()
    {
        return $this->belongsTo(KpiTemplate::class);
    }
}
