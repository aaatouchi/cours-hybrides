<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('etablissements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->timestamps();
        });
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('etablissement_id')->constrained('etablissements');
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->timestamps();
        });
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('promotion_id')->constrained('promotions');
            $table->timestamps();
        });
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('promotion_id')->nullable()->constrained('promotions');
            $table->timestamps();
        });
        Schema::create('type_cours', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('salles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('etablissement_id')->constrained('etablissements');
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->json('devices')->nullable();
            $table->timestamps();
        });
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->foreignId('promotion_id')->constrained('promotions');
            $table->foreignId('ville_id')->nullable()->constrained('villes');
            $table->foreignId('group_id')->nullable()->constrained('groups');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
        Schema::dropIfExists('salles');
        Schema::dropIfExists('type_cours');
        Schema::dropIfExists('options');
        Schema::dropIfExists('groups');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('etablissements');
        Schema::dropIfExists('villes');
    }
};
