<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable(); // blender, 3d_modeling, sculpting, texturing, rendering, 3d_animation, programming, english, design, public_speaking, health, spiritual, sleep
            $table->unsignedTinyInteger('target_level')->default(100); // 0-100
            $table->unsignedTinyInteger('current_level')->default(0);
            $table->string('color_hex')->default('#E88A43');
            $table->text('description')->nullable();
            $table->date('started_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_skills');
    }
};