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
        Schema::create('membre__tontines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')
                  ->constrained('membres')
                  ->onDelete('cascade');

            $table->foreignId('tontine_id')
                  ->constrained('tontines')
                  ->onDelete('cascade');

            // Un même membre ne peut être inscrit qu'une fois dans une même tontine
            $table->unique(['membre_id', 'tontine_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membre__tontines');
    }
};
