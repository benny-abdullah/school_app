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
        Schema::create('school_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 50)->unique();
            $table->foreignId('parent_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->enum('category', [
                'bullying_kekerasan',
                'sarana_prasarana',
                'layanan_akademik',
                'tata_tertib',
                'lainnya'
            ]);
            $table->string('title');
            $table->text('description');
            $table->date('incident_date')->nullable();
            $table->string('incident_location', 150)->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('attachment_photo')->nullable();
            $table->enum('status', ['pending', 'in_investigation', 'resolved', 'rejected'])->default('pending');
            $table->text('investigation_notes')->nullable();
            $table->text('action_taken')->nullable();
            $table->string('follow_up_evidence')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['parent_user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_complaints');
    }
};
