<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biostar_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->foreignId('etablissement_id')->nullable()->constrained('etablissements');
            $table->string('sqlsrv_host');
            $table->string('database');
            $table->string('biostar_username');
            $table->text('biostar_password');
            $table->integer('offset_minutes')->default(0);
            $table->timestamps();
        });

        Schema::create('qr_code_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cours_hybride_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->dateTime('expires_at');
            $table->unsignedBigInteger('created_by_user_id');
            $table->dateTime('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('qr_code_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_session_id')->constrained('qr_code_sessions')->cascadeOnDelete();
            $table->foreignId('cours_hybride_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->dateTime('scanned_at');
            $table->boolean('accepted')->default(false);
            $table->string('failure_reason')->nullable();
            $table->timestamps();
            $table->index(['cours_hybride_id', 'etudiant_id', 'accepted']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_code_scans');
        Schema::dropIfExists('qr_code_sessions');
        Schema::dropIfExists('biostar_configs');
    }
};

