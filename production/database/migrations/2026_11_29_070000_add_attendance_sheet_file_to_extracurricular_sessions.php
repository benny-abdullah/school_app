<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('extracurricular_sessions', function (Blueprint $table) {
            $table->string('attendance_sheet_file')->nullable()->after('instructor_present');
            $table->timestamp('attendance_sheet_uploaded_at')->nullable()->after('attendance_sheet_file');
            $table->foreignId('attendance_sheet_uploaded_by')->nullable()->after('attendance_sheet_uploaded_at')->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('extracurricular_sessions', function (Blueprint $table) {
            $table->dropForeign(['attendance_sheet_uploaded_by']);
            $table->dropColumn([
                'attendance_sheet_file',
                'attendance_sheet_uploaded_at',
                'attendance_sheet_uploaded_by',
            ]);
        });
    }
};
