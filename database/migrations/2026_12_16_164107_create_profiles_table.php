<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('display_name')->nullable();
            $table->string('tagline')->nullable();
            $table->string('alternative_tagline')->nullable();
            $table->text('bio')->nullable();
            $table->text('philosophy')->nullable();
            $table->text('vision')->nullable();
            $table->text('goals')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('location')->nullable();
            $table->string('email_public')->nullable();
            $table->string('phone_public')->nullable();
            $table->json('professional_identities')->nullable(); // array
            $table->enum('status', ['draft','published'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};