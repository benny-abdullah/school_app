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
        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->string('pass_number', 50)->unique();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->enum('reason_category', [
                'sakit_uks',
                'keperluan_keluarga',
                'tugas_sekolah_lomba',
                'dispensasi_khusus'
            ]);
            $table->time('departure_time');
            $table->time('actual_departure_time')->nullable();
            $table->string('escort_name', 150);
            $table->string('escort_relation', 100);
            $table->string('escort_phone', 30)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('issued_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('gate_operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['issued', 'departed', 'cancelled'])->default('issued');
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['created_at', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
    }
};
