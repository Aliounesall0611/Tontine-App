<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tontines', function (Blueprint $table) {
            $table->date('date_fin')->nullable()->after('date_debut');
            $table->string('frequence')->nullable()->after('date_fin'); // ex: 'hebdomadaire', 'mensuelle'
            $table->text('description')->nullable()->after('frequence');
        });
    }

    public function down(): void
    {
        Schema::table('tontines', function (Blueprint $table) {
            $table->dropColumn(['date_fin', 'frequence', 'description']);
        });
    }
};