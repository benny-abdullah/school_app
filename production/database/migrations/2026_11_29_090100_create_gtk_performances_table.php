<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gtk_performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('gtk_activity_categories')->restrictOnDelete();
            $table->date('activity_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->string('title', 255);
            $table->text('description');
            $table->string('photo_evidence', 255);
            $table->enum('capture_method', ['camera_selfie', 'file_upload'])->default('file_upload');
            $table->string('location_tag', 150)->nullable();

            // Status Approval Tunggal Kepala Sekolah
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('activity_date');
            $table->index('status');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtk_performances');
    }
};
