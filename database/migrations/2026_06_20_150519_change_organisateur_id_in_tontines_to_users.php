<?php
// database/migrations/2024_XXXXXX_change_organisateur_id_in_tontines_to_users.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Supprimer d'abord la contrainte existante
        Schema::table('tontines', function (Blueprint $table) {
            $table->dropForeign(['organisateur_id']);
        });

        // Modifier la colonne pour référencer users au lieu de organisateurs
        Schema::table('tontines', function (Blueprint $table) {
            $table->foreign('organisateur_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tontines', function (Blueprint $table) {
            $table->dropForeign(['organisateur_id']);
            $table->foreign('organisateur_id')
                  ->references('id')
                  ->on('organisateurs')
                  ->onDelete('cascade');
        });
    }
};
