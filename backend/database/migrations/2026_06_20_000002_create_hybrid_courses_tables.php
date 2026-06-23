<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hybrid_courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->time('pointage_start_hour');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->unsignedSmallInteger('tolerance');
            $table->enum('attendance_mode', ['normal', 'bicheck'])->index();
            $table->unsignedSmallInteger('exit_capture_window')->nullable();
            $table->enum('tracking_method', ['biostar', 'qr_code'])->index();
            $table->string('annee_universitaire', 20);
            $table->foreignId('etablissement_id')->constrained('etablissements');
            $table->foreignId('promotion_id')->constrained('promotions');
            $table->foreignId('type_cours_id')->constrained('type_cours');
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->foreignId('option_id')->nullable()->constrained('options');
            $table->unsignedBigInteger('enseignant_id');
            $table->string('enseignant_name')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['date', 'promotion_id', 'enseignant_id']);
        });

        Schema::create('cours_hybride_salle', function (Blueprint $table) {
            $table->foreignId('hybrid_course_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->foreignId('salle_id')->constrained('salles')->cascadeOnDelete();
            $table->primary(['hybrid_course_id', 'salle_id']);
        });

        Schema::create('cours_hybride_group', function (Blueprint $table) {
            $table->foreignId('hybrid_course_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->primary(['hybrid_course_id', 'group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours_hybride_group');
        Schema::dropIfExists('cours_hybride_salle');
        Schema::dropIfExists('hybrid_courses');
    }
};

