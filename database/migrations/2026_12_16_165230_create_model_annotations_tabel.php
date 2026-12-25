<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('model_annotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('three_d_model_id')->constrained('three_d_models')->cascadeOnDelete();
            $table->string('label');
            $table->text('description')->nullable();
            $table->json('position')->nullable(); // {x,y,z}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_annotations');
    }
};