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
        // 1. Master Data Ekstrakurikuler
        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // EKS-PRAMUKA, EKS-TARI, dll
            $table->string('name'); // Pramuka Penggalang, Seni Tari Pasuruan, dll
            $table->string('category')->default('Pilihan'); // Wajib, Kesenian, Olahraga, Keilmuan
            $table->string('instructor_name'); // Nama Pembina / Pelatih
            $table->string('instructor_phone')->nullable();
            $table->string('schedule_day'); // Senin, Selasa, ..., Sabtu
            $table->string('schedule_time_start')->default('14:00');
            $table->string('schedule_time_end')->default('16:00');
            $table->string('location')->default('Halaman Sekolah'); // Aula, Lapangan, dll
            $table->unsignedInteger('quota')->default(30);
            $table->unsignedTinyInteger('target_grade_min')->default(3); // Minimal kelas 3
            $table->unsignedTinyInteger('target_grade_max')->default(6); // Maksimal kelas 6
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Pendaftaran & Permohonan Keikutsertaan Ekskul oleh Orang Tua
        Schema::create('extracurricular_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('extracurricular_id')->constrained('extracurriculars')->onDelete('cascade');
            $table->string('academic_year')->default('2025/2026');
            $table->date('registration_date');
            $table->foreignId('parent_user_id')->constrained('users')->onDelete('cascade');
            $table->text('parent_notes')->nullable(); // Riwayat alergi, kondisi kesehatan khusus, dsb
            
            // Tahap 1: Approval Wali Kelas
            $table->enum('homeroom_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('homeroom_approved_at')->nullable();
            $table->text('homeroom_notes')->nullable();

            // Tahap 2: Approval Kepala Sekolah (Pengesahan Akhir)
            $table->enum('admin_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('admin_approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('admin_approved_at')->nullable();
            $table->text('admin_notes')->nullable();

            // Status Final
            $table->enum('final_status', ['submitted', 'approved', 'rejected', 'cancelled'])->default('submitted');
            $table->timestamps();

            $table->unique(['student_id', 'extracurricular_id', 'academic_year'], 'unique_student_ekskul_year');
        });

        // 3. Sesi Kegiatan / Pertemuan Latihan Mingguan
        Schema::create('extracurricular_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extracurricular_id')->constrained('extracurriculars')->onDelete('cascade');
            $table->date('session_date');
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->text('activity_summary')->nullable(); // Materi latihan / jurnal pertemuan
            $table->string('instructor_present')->nullable(); // Nama pelatih yang hadir
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Operator / Admin
            $table->timestamps();
        });

        // 4. Presensi / Kehadiran Siswa per Sesi Latihan
        Schema::create('extracurricular_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('extracurricular_sessions')->onDelete('cascade');
            $table->foreignId('enrollment_id')->constrained('extracurricular_enrollments')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
            $table->string('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade'); // Operator / Admin
            $table->timestamps();

            $table->unique(['session_id', 'student_id'], 'unique_session_student_attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extracurricular_attendances');
        Schema::dropIfExists('extracurricular_sessions');
        Schema::dropIfExists('extracurricular_enrollments');
        Schema::dropIfExists('extracurriculars');
    }
};
