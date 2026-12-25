
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('company');
            $table->string('position');
            $table->string('location')->nullable();
            $table->string('job_type')->nullable(); // full_time, internship, part_time, freelance, contract
            $table->string('source')->nullable(); // linkedin, glints, jobstreet, referral, dll.
            $table->string('application_url')->nullable();
            $table->date('applied_at')->nullable();
            $table->date('deadline')->nullable();
            $table->enum('status', ['saved', 'applied', 'screening', 'interview', 'offered', 'rejected', 'accepted', 'withdrawn'])->default('saved');
            $table->string('salary_range')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_job_applications');
    }
};