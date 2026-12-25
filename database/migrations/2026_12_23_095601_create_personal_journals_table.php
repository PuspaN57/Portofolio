<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('journal_date');
            $table->string('title')->nullable();
            $table->text('mood')->nullable(); // sangat_baik, baik, netral, buruk, sangat_buruk
            $table->text('content')->nullable();
            $table->text('gratitude')->nullable();
            $table->text('wins')->nullable();
            $table->text('challenges')->nullable();
            $table->text('tomorrow_plan')->nullable();
            $table->unsignedTinyInteger('energy_level')->nullable(); // 1-10
            $table->timestamps();
            $table->unique(['user_id', 'journal_date']);
            $table->index('journal_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_journals');
    }
};