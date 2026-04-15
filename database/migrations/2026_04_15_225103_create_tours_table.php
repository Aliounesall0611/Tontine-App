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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_id')
                  ->constrained('tontines')
                  ->onDelete('cascade');
            $table->unsignedInteger('numero_tour'); // 1, 2, 3, ...
            $table->date('date_tour')->nullable();

            // Bénéficiaire du tour (peut être null si pas encore choisi)
            $table->foreignId('beneficiaire_id')
                  ->nullable()
                  ->constrained('membres')
                  ->nullOnDelete();

            $table->boolean('termine')->default(false);
             $table->unique(['tontine_id', 'numero_tour']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
