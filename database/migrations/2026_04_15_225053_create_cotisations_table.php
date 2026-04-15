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
        Schema::create('cotisations', function (Blueprint $table) {
            $table->id();
             $table->foreignId('membre_id')
                  ->constrained('membres')
                  ->onDelete('cascade');

            $table->foreignId('tontine_id')
                  ->constrained('tontines')
                  ->onDelete('cascade');

            $table->foreignId('tour_id')
                  ->nullable()
                  ->constrained('tours')
                  ->nullOnDelete();

            $table->decimal('montant', 15, 2);
            $table->date('date_paiement')->nullable();
            $table->boolean('est_paye')->default(true);
            $table->unique(['membre_id', 'tontine_id', 'tour_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotisations');
    }
};
