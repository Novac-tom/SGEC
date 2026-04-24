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
            // Supprimer les champs financiers (cas particulier)
            $table->dropColumn(['montant', 'beneficiaire', 'rubrique_budgetaire', 'compte_rib']);

            // Ajouter les champs administratifs standards
            $table->string('mode_reception')->nullable()->after('date_reception');
            $table->date('date_document')->nullable()->after('num_document');
            $table->string('service_destinataire')->nullable()->after('expediteur');
            $table->enum('priorite', ['normal', 'urgent', 'tres_urgent'])->default('normal')->after('service_destinataire');
            $table->text('instruction')->nullable()->after('commentaire');
            $table->date('delai_reponse')->nullable()->after('instruction');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->decimal('montant', 15, 2)->nullable();
            $table->string('beneficiaire')->nullable();
            $table->string('rubrique_budgetaire')->nullable();
            $table->string('compte_rib')->nullable();
            
            $table->dropColumn(['mode_reception', 'date_document', 'service_destinataire', 'priorite', 'instruction', 'delai_reponse']);
        });
    }
};
