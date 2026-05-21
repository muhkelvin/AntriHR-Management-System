<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BpjsSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'health_company_percent',
        'health_employee_percent',
        'health_max_salary',
        'jht_company_percent',
        'jht_employee_percent',
        'jp_company_percent',
        'jp_employee_percent',
        'jp_max_salary',
        'jkk_percent',
        'jkm_percent',
        'effective_date',
    ];

    protected $casts = [
        'health_company_percent' => 'decimal:2',
        'health_employee_percent' => 'decimal:2',
        'health_max_salary' => 'decimal:2',
        'jht_company_percent' => 'decimal:2',
        'jht_employee_percent' => 'decimal:2',
        'jp_company_percent' => 'decimal:2',
        'jp_employee_percent' => 'decimal:2',
        'jp_max_salary' => 'decimal:2',
        'jkk_percent' => 'decimal:2',
        'jkm_percent' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
