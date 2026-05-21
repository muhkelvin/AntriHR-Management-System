<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('contract_number', 100)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('contract_type', 100)->nullable();
            $table->string('file_path', 255)->nullable();
            $table->boolean('is_notified')->default(false);
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
            
            $table->index('end_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_contracts');
    }
};
