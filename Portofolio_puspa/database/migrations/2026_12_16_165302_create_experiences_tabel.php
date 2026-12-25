<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('organization');
            $table->string('position');
            $table->string('category'); // internship, freelance, professional_work, mentoring, collaboration, production, volunteering
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->text('responsibilities')->nullable(); // JSON or newline
            $table->text('skills')->nullable();
            $table->string('documentation_path')->nullable();
            $table->foreignId('related_project_id')->nullable()->constrained('projects')->nullOnDelete();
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
        Schema::dropIfExists('experiences');
    }
};