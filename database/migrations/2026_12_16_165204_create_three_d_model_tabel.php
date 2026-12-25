<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('three_d_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('modelable_type')->nullable();
            $table->unsignedBigInteger('modelable_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('file_path');              // private storage: storage/app/private/models
            $table->string('thumbnail_path')->nullable();
            $table->json('environment_settings')->nullable(); // lighting, bg, camera preset
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('polygon_count')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['modelable_type','modelable_id']);
            $table->index(['status','is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('three_d_models');
    }
};