<?php
// database/migrations/2026_06_21_xxxxxx_add_foreign_key_to_tontines_organisateur_id.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::table('tontines', function (Blueprint $table) {
            // Pour SQLite, nous devons supprimer et recréer
        });
    }

    public function down(): void
    {
        //
    }
};
