<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_debts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('creditor')->nullable();
            $table->bigInteger('total_amount');
            $table->bigInteger('paid_amount')->default(0);
            $table->date('due_date')->nullable();
            $table->unsignedTinyInteger('installment_count')->nullable();
            $table->bigInteger('installment_amount')->nullable();
            $table->enum('status', ['active', 'paid', 'overdue'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_debts');
    }
};