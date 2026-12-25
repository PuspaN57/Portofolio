<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('experience_albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // education, internship, professional_work, mentoring, competition, collaboration, behind_the_scenes, campus_activities, personal_milestones
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_photo_path')->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_albums');
    }
};