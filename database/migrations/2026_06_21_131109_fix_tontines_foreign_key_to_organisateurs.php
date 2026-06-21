<?php
// database/migrations/2026_06_21_xxxxxx_fix_tontines_foreign_key_to_organisateurs.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pour SQLite, nous devons recréer la table
        // 1. Créer une table temporaire
        Schema::create('tontines_new', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->date('date_debut');
            $table->double('montant_base');
            $table->integer('nbre_personne');
            $table->double('montant_total');
            $table->decimal('taux')->default(5.0);
            $table->double('montant_taux');
            // Clé étrangère vers organisateurs (corrigée)
            $table->foreignId('organisateur_id')
                  ->constrained('organisateurs')
                  ->onDelete('cascade');
            $table->timestamps();
            $table->date('date_fin')->nullable();
            $table->string('frequence')->nullable();
            $table->text('description')->nullable();
        });

        // 2. Copier les données
        DB::statement('INSERT INTO tontines_new (id, nom, date_debut, montant_base, nbre_personne, montant_total, taux, montant_taux, organisateur_id, created_at, updated_at) SELECT id, nom, date_debut, montant_base, nbre_personne, montant_total, taux, montant_taux, organisateur_id, created_at, updated_at FROM tontines');

        // 3. Supprimer l'ancienne table
        Schema::dropIfExists('tontines');

        // 4. Renommer la nouvelle table
        Schema::rename('tontines_new', 'tontines');
    }

    public function down(): void
    {
        // Recréer l'ancienne table avec la mauvaise clé étrangère
        Schema::dropIfExists('tontines');
        // ... (recréer l'ancienne structure)
    }
};