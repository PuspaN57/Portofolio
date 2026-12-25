<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_competitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('organizer')->nullable();
            $table->string('category')->nullable();
            $table->string('registration_url')->nullable();
            $table->unsignedBigInteger('registration_fee')->nullable();
            $table->date('registration_open')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->date('submission_deadline')->nullable();
            $table->date('event_start')->nullable();
            $table->date('event_end')->nullable();
            $table->text('requirements')->nullable();
            $table->text('prize')->nullable();
            $table->enum('status', [
                'discovered', 'considering', 'will_join', 'registered',
                'working', 'submitted', 'waiting_result', 'won', 'completed', 'skipped',
            ])->default('discovered');
            $table->unsignedTinyInteger('prep_progress')->default(0);
            $table->text('notes')->nullable();
            $table->text('result_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'submission_deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_competitions');
    }
};