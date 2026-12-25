<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_goal_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained('personal_goals')->cascadeOnDelete();
            $table->date('week_start'); // Monday of that week
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('notes')->nullable();
            $table->text('wins')->nullable();
            $table->text('challenges')->nullable();
            $table->text('next_week_plan')->nullable();
            $table->timestamps();
            $table->unique(['goal_id', 'week_start']);
            $table->index('week_start');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_goal_evaluations');
    }
};