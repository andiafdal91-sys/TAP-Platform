<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('source')->nullable(); // job portal, referral, dll
            $table->enum('status', [
                'applied', 'screening', 'hr_interview', 'user_interview',
                'offering', 'medical_checkup', 'join', 'rejected',
            ])->default('applied');
            $table->timestamp('current_stage_since')->useCurrent();
            $table->timestamps();

            $table->index(['status', 'current_stage_since']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
