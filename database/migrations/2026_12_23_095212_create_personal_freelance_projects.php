<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_freelance_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained('personal_clients')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('service_type')->nullable(); // 3d_modeling, mascot, animation, illustration, web, dll.
            $table->bigInteger('total_price')->default(0);
            $table->bigInteger('paid_amount')->default(0);
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->date('completed_at')->nullable();
            $table->enum('status', ['draft', 'quoted', 'in_progress', 'review', 'completed', 'cancelled'])->default('draft');
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_freelance_projects');
    }
};