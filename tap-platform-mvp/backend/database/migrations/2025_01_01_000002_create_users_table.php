<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            // role stored redundantly for fast checks; source of truth is
            // spatie/laravel-permission model_has_roles pivot (added by that
            // package's own migration when composer install runs)
            $table->string('role')->default('talent_acquisition');
            $table->foreignId('department_id')->nullable()->constrained();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
