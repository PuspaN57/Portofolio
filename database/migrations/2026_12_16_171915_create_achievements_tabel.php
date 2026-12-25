<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // competition, award, certificate, academic, professional_contribution, personal_milestone
            $table->string('issuer')->nullable();
            $table->date('achieved_at')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('credential_url')->nullable();
            $table->enum('status', ['draft','published'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};