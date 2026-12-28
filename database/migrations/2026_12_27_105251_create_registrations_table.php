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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('students')->cascadeOnDelete();

            $table->string('registration_number')->unique()->nullable();
            $table->string('school_level')->nullable();
            $table->string('major')->nullable();
            $table->string('origin_school')->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('uniform_size')->nullable();
            $table->string('practice_uniform_size')->nullable();
            $table->string('registration_type')->nullable();
            $table->string('dorm_block')->nullable();
            $table->dateTime('agreed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
