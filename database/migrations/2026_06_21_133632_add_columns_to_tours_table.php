<?php
// database/migrations/2026_06_21_xxxxxx_add_columns_to_tours_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('tours', 'montant')) {
                $table->decimal('montant', 15, 2)->nullable()->after('date_tour');
            }
            if (!Schema::hasColumn('tours', 'statut')) {
                $table->enum('statut', ['ouvert', 'clos'])->default('ouvert')->after('montant');
            }
            if (!Schema::hasColumn('tours', 'description')) {
                $table->text('description')->nullable()->after('statut');
            }

            // Renommer date_tour en date si nécessaire
            if (Schema::hasColumn('tours', 'date_tour') && !Schema::hasColumn('tours', 'date')) {
                $table->renameColumn('date_tour', 'date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['montant', 'statut', 'description']);
            if (Schema::hasColumn('tours', 'date') && !Schema::hasColumn('tours', 'date_tour')) {
                $table->renameColumn('date', 'date_tour');
            }
        });
    }
};
