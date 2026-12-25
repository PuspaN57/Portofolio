<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_skill_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_id')->constrained('personal_skills')->cascadeOnDelete();
            $table->date('log_date');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->string('resource_url')->nullable();
            $table->timestamps();
            $table->index(['skill_id', 'log_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_skill_logs');
    }
};