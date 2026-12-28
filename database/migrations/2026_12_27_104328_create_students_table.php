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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained('guardians')->cascadeOnDelete();

            $table->string('nik', 16)->nullable();
            $table->string('family_card_number', 16)->nullable();
            $table->string('nisn', 10)->nullable();
            $table->string('bpjs_number', 20)->nullable();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('gender')->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->integer('child_order')->nullable();
            $table->integer('sibling_count')->nullable();
            $table->string('father_nik', 16)->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_nik', 16)->nullable();
            $table->string('mother_name')->nullable();
            $table->text('medical_notes')->nullable();
            $table->text('address')->nullable();
            $table->string('village')->nullable();
            $table->string('district')->nullable();
            $table->string('regency')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('photo_path')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
