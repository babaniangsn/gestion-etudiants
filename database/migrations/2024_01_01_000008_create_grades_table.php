<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('cours_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('annee_scolaire_id')->constrained('annees_scolaires')->onDelete('cascade');
            $table->decimal('note_controle', 4, 2)->default(0); // contrôle continu (sur 20)
            $table->decimal('note_examen', 4, 2)->default(0);   // examen (sur 20)
            $table->decimal('moyenne', 4, 2)->default(0);       // calculée: 40% controle + 60% examen
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
