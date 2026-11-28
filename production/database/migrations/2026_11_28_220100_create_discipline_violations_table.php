<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('discipline_violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('discipline_rule_id')->constrained('discipline_rules')->restrictOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('incident_date');
            $table->time('incident_time')->nullable();
            $table->string('location', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('evidence_photo', 255)->nullable();
            $table->integer('points_deducted')->default(5);
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('approval_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('action_taken', 255)->nullable();
            $table->timestamps();

            // Indeks untuk pencarian dan filter cepat
            $table->index(['student_id', 'approval_status']);
            $table->index(['incident_date', 'approval_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discipline_violations');
    }
};
