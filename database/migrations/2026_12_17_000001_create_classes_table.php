<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Table des classes (une classe = un niveau + une filière). */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();             // ex. L1-IAD
            $table->string('libelle', 150);                   // ex. Licence 1 Intelligence artificielle
            $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2'])->index();
            $table->string('filiere', 100);
            $table->unsignedSmallInteger('effectif_max')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
