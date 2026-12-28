<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('personal_savings_transactions')) {
            return;
        }

        Schema::create('personal_savings_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('savings_goal_id')->constrained('personal_savings_goals')->cascadeOnDelete();
            $table->bigInteger('amount'); // positive = deposit, negative = withdrawal
            $table->enum('type', ['deposit', 'withdrawal'])->default('deposit');
            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['savings_goal_id', 'transaction_date'], 'pst_goal_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_savings_transactions');
    }
};