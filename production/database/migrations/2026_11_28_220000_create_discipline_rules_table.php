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
        Schema::create('discipline_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->enum('category', ['ringan', 'sedang', 'berat'])->default('ringan');
            $table->string('name', 150);
            $table->integer('points_deduction')->default(5);
            $table->string('recommended_action', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discipline_rules');
    }
};
