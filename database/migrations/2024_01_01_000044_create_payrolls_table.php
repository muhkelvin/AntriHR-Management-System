<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('base_salary', 15, 2);
            $table->decimal('total_allowances', 15, 2);
            $table->decimal('total_deductions', 15, 2);
            $table->decimal('gross_salary', 15, 2);
            $table->decimal('pph21_amount', 15, 2);
            $table->decimal('bpjs_health_employee', 15, 2);
            $table->decimal('bpjs_employment_employee', 15, 2);
            $table->decimal('bpjs_health_company', 15, 2);
            $table->decimal('bpjs_employment_company', 15, 2);
            $table->decimal('net_salary', 15, 2);
            $table->integer('working_days');
            $table->integer('present_days');
            $table->integer('absent_days');
            $table->decimal('late_deduction', 15, 2)->default(0);
            $table->decimal('overtime_pay', 15, 2)->default(0);
            $table->string('payslip_path', 255)->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
