<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('matricule')->unique();
            $table->timestamps();
        });

        Schema::create('hybrid_course_student', function (Blueprint $table) {
            $table->foreignId('hybrid_course_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['hybrid_course_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hybrid_course_student');
        Schema::dropIfExists('students');
    }
};
