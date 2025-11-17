<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Méthode 1 : Modifier la colonne enum (MySQL)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'organizer', 'participant'])
                  ->default('participant')
                  ->change();
        });

        // Méthode 2 : Mettre à jour les valeurs existantes
        DB::table('users')->where('role', 'user')->update(['role' => 'participant']);
        // Les 'admin' restent 'admin'
    }

    public function down(): void
    {
        // Revenir aux anciennes valeurs si nécessaire
        DB::table('users')->where('role', 'participant')->update(['role' => 'user']);
        DB::table('users')->where('role', 'organizer')->update(['role' => 'user']);
        
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])
                  ->default('user')
                  ->change();
        });
    }
};