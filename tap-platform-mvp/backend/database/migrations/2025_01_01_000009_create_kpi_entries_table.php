<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained();
            $table->char('period', 7); // format YYYY-MM
            $table->foreignId('submitted_by')->nullable()->constrained('users');
            $table->enum('status', [
                'not_filled', 'in_progress', 'review', 'approved', 'rejected', 'overdue',
            ])->default('not_filled');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['department_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_entries');
    }
};
