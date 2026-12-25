<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->longText('background')->nullable();
            $table->longText('objective')->nullable();
            $table->longText('creative_process')->nullable();
            $table->longText('challenges')->nullable();
            $table->longText('tools_technology')->nullable();
            $table->longText('final_result')->nullable();
            $table->string('role')->nullable();
            $table->string('client')->nullable();
            $table->date('project_date')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('cover_alt')->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status','is_featured']);
            $table->index(['category_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};