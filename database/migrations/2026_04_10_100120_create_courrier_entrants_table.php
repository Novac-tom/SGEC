<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('courriers_entrants', function (Blueprint $table) {
            $table->id();
            $table->string('numero_auto')->unique(); // ENT-2026-001
            $table->date('date_reception');
            $table->string('expediteur');
            $table->string('provenance')->nullable();
            $table->string('objet');
            $table->enum('type', ['administratif', 'judiciaire', 'financier', 'autre'])
                  ->default('administratif');
            $table->enum('statut', ['recu', 'en_cours', 'traite', 'en_retard'])
                  ->default('recu');
            $table->string('fichier_pdf')->nullable();
            $table->text('commentaire')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers_entrants');
    }
};