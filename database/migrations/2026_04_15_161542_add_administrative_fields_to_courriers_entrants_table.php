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
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->integer('num_ordre')->nullable()->after('id');
            $table->string('num_document')->nullable()->after('date_reception');
            $table->string('num_correspondance')->nullable()->after('num_document');
            $table->date('date_correspondance')->nullable()->after('num_correspondance');
            $table->string('num_reponse')->nullable()->after('objet');
            $table->date('date_reponse')->nullable()->after('num_reponse');
        });
    }

    public function down(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->dropColumn(['num_ordre', 'num_document', 'num_correspondance', 'date_correspondance', 'num_reponse', 'date_reponse']);
        });
    }

};
