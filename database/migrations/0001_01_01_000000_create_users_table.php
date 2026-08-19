<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            // Rôle de l'utilisateur : admin, professeur ou etudiant
            $table->enum('role', ['admin', 'professeur', 'etudiant'])->default('etudiant');
            $table->rememberToken();
            $table->timestamps();
        });

        // Insérer l'utilisateur admin par défaut
        DB::table('users')->insert([
            'name' => 'Administrateur',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456789'), // mot de passe sécurisé
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
