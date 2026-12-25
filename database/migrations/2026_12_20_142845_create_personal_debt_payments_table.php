<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debt_id')->constrained('personal_debts')->cascadeOnDelete();
            $table->bigInteger('amount');
            $table->date('paid_at');
            $table->string('method')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_debt_payments');
    }
};