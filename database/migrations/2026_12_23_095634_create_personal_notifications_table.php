<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('category'); // task, competition, finance, savings, habit, goal, journal, general
            $table->string('priority')->default('normal'); // low, normal, high, urgent
            $table->string('related_type')->nullable(); // polymorphic
            $table->unsignedBigInteger('related_id')->nullable();
            $table->dateTime('remind_at')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->dateTime('dismissed_at')->nullable();
            $table->string('action_url')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read_at']);
            $table->index(['user_id', 'category']);
            $table->index('remind_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_notifications');
    }
};