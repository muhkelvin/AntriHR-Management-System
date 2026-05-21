<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_period_id',
        'employee_id',
        'base_salary',
        'total_allowances',
        'total_deductions',
        'gross_salary',
        'pph21_amount',
        'bpjs_health_employee',
        'bpjs_employment_employee',
        'bpjs_health_company',
        'bpjs_employment_company',
        'net_salary',
        'working_days',
        'present_days',
        'absent_days',
        'late_deduction',
        'overtime_pay',
        'payslip_path',
        'sent_at',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'pph21_amount' => 'decimal:2',
        'bpjs_health_employee' => 'decimal:2',
        'bpjs_employment_employee' => 'decimal:2',
        'bpjs_health_company' => 'decimal:2',
        'bpjs_employment_company' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'late_deduction' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'sent_at' => 'datetime',
    ];

    public function payrollPeriod()
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function details()
    {
        return $this->hasMany(PayrollDetail::class);
    }
}
