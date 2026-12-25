<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_transactions', function (Blueprint $table) {
            $table->index(['user_id', 'transaction_date'], 'idx_transactions_user_date');
        });

        Schema::table('personal_tasks', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'deadline'], 'idx_tasks_user_status_deadline');
        });

        Schema::table('personal_goals', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'idx_goals_user_status');
        });
    }

    public function down(): void
    {
        Schema::table('personal_transactions', fn (Blueprint $t) => $t->dropIndex('idx_transactions_user_date'));
        Schema::table('personal_tasks', fn (Blueprint $t) => $t->dropIndex('idx_tasks_user_status_deadline'));
        Schema::table('personal_goals', fn (Blueprint $t) => $t->dropIndex('idx_goals_user_status'));
    }
};