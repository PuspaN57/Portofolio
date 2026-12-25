<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('personal_transaction_categories')->nullOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->bigInteger('amount'); // rupiah, positif
            $table->date('transaction_date');
            $table->string('payment_method')->nullable(); // cash, transfer, e-wallet, etc.
            $table->string('reference')->nullable(); // no. invoice / bukti
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_rule')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'transaction_date']);
            $table->index(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_transactions');
    }
};