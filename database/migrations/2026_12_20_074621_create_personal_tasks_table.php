<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable(); // kerja, kuliah, skripsi, freelance, pribadi, lomba, ibadah, olahraga, belajar
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->unsignedTinyInteger('priority')->default(3); // 1=tertinggi, 5=terendah
            $table->enum('status', ['not_started', 'in_progress', 'pending', 'done'])->default('not_started');
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_rule')->nullable(); // daily, weekly, monthly
            $table->date('recurrence_end')->nullable();
            $table->foreignId('parent_task_id')->nullable()->constrained('personal_tasks')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'deadline']);
            $table->index(['user_id', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_tasks');
    }
};