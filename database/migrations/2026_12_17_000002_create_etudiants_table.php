<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Table des étudiants : chaque étudiant appartient (au plus) à une classe. */
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('matricule', 20)->unique();        // ex. ETU-2026-0034
            $table->string('prenom', 80);
            $table->string('nom', 80);
            $table->enum('sexe', ['F', 'M']);
            $table->date('date_naissance')->nullable();
            $table->string('email', 150)->unique();
            $table->string('telephone', 20)->nullable();
            $table->foreignId('classe_id')
                ->nullable()
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->nullOnDelete();                              // classe supprimée => étudiant sans classe
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
