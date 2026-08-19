<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Exemple : 6ème, 5ème, Terminale...
        Schema::create('niveaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');       // ex: "6ème A"
            $table->string('cycle')->nullable(); // ex: "Collège", "Lycée"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveaux');
    }
};
