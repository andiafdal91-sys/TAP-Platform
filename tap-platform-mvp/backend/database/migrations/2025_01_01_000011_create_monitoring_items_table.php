<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_items', function (Blueprint $table) {
            $table->id();
            // vacancy_sla | interview_due | probation_due | kpi_due |
            // contract_due | pending_approval | outstanding_task
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->string('title');
            $table->foreignId('owner_user_id')->nullable()->constrained('users');
            $table->foreignId('department_id')->nullable()->constrained();
            $table->date('due_date')->nullable();
            $table->enum('severity', ['overdue', 'due_soon', 'complete'])
                ->default('due_soon');
            $table->timestamp('recalculated_at')->useCurrent();
            $table->timestamps();

            $table->index(['source_type', 'severity']);
            $table->index(['owner_user_id', 'severity']);
            $table->unique(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_items');
    }
};
