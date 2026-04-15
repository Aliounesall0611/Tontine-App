<?php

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
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->date('date_debut');
            $table->double('montant_base');
            $table->integer('nbre_personne');
            $table->double('montant_total');
            $table->decimal('taux')->default(5.0);
            $table->double('montant_taux');

            //Cle etrangere vers organisateurs
            $table->foreignId('organisateur_id')->constrained('organisateurs')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
