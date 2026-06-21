<?php
// database/migrations/2026_06_21_xxxxxx_add_organisateur_id_to_membres_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            // Vérifier si la colonne n'existe pas déjà
            if (!Schema::hasColumn('membres', 'organisateur_id')) {
                $table->foreignId('organisateur_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('organisateurs')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->dropForeign(['organisateur_id']);
            $table->dropColumn('organisateur_id');
        });
    }
};
