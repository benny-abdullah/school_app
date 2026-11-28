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
        Schema::create('student_merits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('category', [
                'akademik',
                'non_akademik',
                'karakter_teladan',
                'kepramukaan_keagamaan'
            ]);
            $table->enum('level', ['sekolah', 'kecamatan', 'kota', 'provinsi', 'nasional'])->default('sekolah');
            $table->string('title');
            $table->string('organizer')->nullable();
            $table->date('award_date');
            $table->integer('points_reward')->default(5);
            $table->string('certificate_photo')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('approval_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'approval_status']);
            $table->index(['category', 'level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_merits');
    }
};
