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
            $table->decimal('montant', 15, 2)->nullable()->after('num_correspondance');
            $table->string('beneficiaire')->nullable()->after('montant');
            $table->string('rubrique_budgetaire')->nullable()->after('beneficiaire');
            $table->string('compte_rib')->nullable()->after('rubrique_budgetaire');
            $table->enum('workflow_status', ['pending', 'approved', 'rejected'])->default('pending')->after('compte_rib');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->dropColumn(['montant', 'beneficiaire', 'rubrique_budgetaire', 'compte_rib', 'workflow_status']);
        });
    }
};
