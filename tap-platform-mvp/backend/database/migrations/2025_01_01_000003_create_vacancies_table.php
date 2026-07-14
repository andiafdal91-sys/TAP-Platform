<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('department_id')->constrained();
            $table->foreignId('requester_id')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->enum('status', ['draft', 'approval', 'open', 'recruitment', 'closed'])
                ->default('draft');
            $table->unsignedInteger('hiring_target')->default(1);
            $table->enum('hiring_priority', ['low', 'medium', 'high', 'urgent'])
                ->default('medium');
            $table->unsignedInteger('sla_days')->default(30);
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'sla_days']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
