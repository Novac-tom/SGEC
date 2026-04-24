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
        Schema::table('suivis', function (Blueprint $table) {
            $table->string('type_changement')->nullable()->after('courrier_id'); // statut, assignation, service
            $table->string('ancienne_valeur')->nullable()->after('type_changement');
            $table->string('nouvelle_valeur')->nullable()->after('ancienne_valeur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suivis', function (Blueprint $table) {
            $table->dropColumn(['type_changement', 'ancienne_valeur', 'nouvelle_valeur']);
        });
    }
};
