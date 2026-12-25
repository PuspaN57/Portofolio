<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('timeline', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->date('event_date')->nullable();
            $table->string('year_label')->nullable();
            $table->string('category')->nullable(); // education, career, milestone, skill
            $table->string('icon')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('status', ['draft','published'])->default('published');
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline');
    }
};