<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_competition_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('personal_competitions')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_competition_documents');
    }
};