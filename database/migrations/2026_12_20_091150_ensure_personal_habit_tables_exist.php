<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('personal_habits')) {
            Schema::create('personal_habits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('personal_habit_logs')) {
            Schema::create('personal_habit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('habit_id')->constrained('personal_habits')->cascadeOnDelete();
                $table->date('logged_date');
                $table->boolean('is_done')->default(false);
                $table->text('note')->nullable();
                $table->timestamps();
                $table->unique(['habit_id', 'logged_date']);
            });
        } else {
            Schema::table('personal_habit_logs', function (Blueprint $table) {
                if (! Schema::hasColumn('personal_habit_logs', 'habit_id')) {
                    $table->foreignId('habit_id')->nullable()->constrained('personal_habits')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('personal_habit_logs', 'logged_date')) {
                    $table->date('logged_date')->nullable();
                }
                if (! Schema::hasColumn('personal_habit_logs', 'is_done')) {
                    $table->boolean('is_done')->default(false);
                }
                if (! Schema::hasColumn('personal_habit_logs', 'note')) {
                    $table->text('note')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // sengaja kosong, supaya data habit tidak terhapus tidak sengaja
    }
};