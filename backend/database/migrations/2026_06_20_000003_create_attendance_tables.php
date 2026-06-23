<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cours_hybride_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
            $table->enum('status', ['present', 'late', 'absent', 'pending_entry', 'pending_exit', 'left_early'])->index();
            $table->dateTime('punch_in')->nullable();
            $table->dateTime('punch_out')->nullable();
            $table->dateTime('punch_time')->nullable();
            $table->string('device_name')->nullable();
            $table->string('source', 30)->default('biostar');
            $table->boolean('is_manual_override')->default(false);
            $table->dateTime('computed_at')->nullable();
            $table->timestamps();
            $table->unique(['cours_hybride_id', 'etudiant_id']);
        });

        Schema::create('session_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
            $table->foreignId('cours_hybride_id')->constrained('hybrid_courses')->cascadeOnDelete();
            $table->date('date_session');
            $table->string('status', 30);
            $table->boolean('is_absent');
            $table->string('source', 30);
            $table->dateTime('computed_at');
            $table->timestamps();
            $table->unique(['etudiant_id', 'cours_hybride_id', 'date_session'], 'snapshot_unique');
        });

        Schema::create('attendance_state_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_state_id')->constrained('attendance_states')->cascadeOnDelete();
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('motif');
            $table->unsignedBigInteger('changed_by_user_id');
            $table->dateTime('changed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_state_histories');
        Schema::dropIfExists('session_snapshots');
        Schema::dropIfExists('attendance_states');
    }
};

