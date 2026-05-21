<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bpjs_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->decimal('health_company_percent', 5, 2)->default(4.00);
            $table->decimal('health_employee_percent', 5, 2)->default(1.00);
            $table->decimal('health_max_salary', 15, 2);
            $table->decimal('jht_company_percent', 5, 2)->default(3.70);
            $table->decimal('jht_employee_percent', 5, 2)->default(2.00);
            $table->decimal('jp_company_percent', 5, 2)->default(2.00);
            $table->decimal('jp_employee_percent', 5, 2)->default(1.00);
            $table->decimal('jp_max_salary', 15, 2);
            $table->decimal('jkk_percent', 5, 2)->default(0.24);
            $table->decimal('jkm_percent', 5, 2)->default(0.30);
            $table->date('effective_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpjs_settings');
    }
};
