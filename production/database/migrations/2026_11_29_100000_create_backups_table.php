<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * ISO/IEC 27001:2022 Klausul A.8.13 - Information Backup
     */
    public function up(): void
    {
        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->unique();
            $table->string('disk')->default('local');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0); // in bytes
            $table->string('type')->default('manual_snapshot'); // manual_snapshot, automated_daily, pre_restore_backup
            $table->string('status')->default('completed'); // completed, failed
            $table->string('checksum', 64)->nullable(); // SHA-256 hash for tamper-proof verification
            $table->unsignedInteger('tables_count')->default(0);
            $table->unsignedInteger('records_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backups');
    }
};
