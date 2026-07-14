<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['hr', 'user']);
            $table->timestamp('scheduled_at');
            $table->foreignId('interviewer_id')->constrained('users');
            $table->enum('status', ['scheduled', 'done', 'no_show', 'cancelled'])
                ->default('scheduled');
            $table->unsignedTinyInteger('score')->nullable();
            $table->enum('result', ['pass', 'fail', 'hold'])->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('feedback_submitted_at')->nullable();
            $table->timestamps();

            $table->index(['scheduled_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
