<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->text('signature')->nullable()->after('fichier_pdf');
            $table->foreignId('signe_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('signe_le')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->dropColumn(['signature', 'signe_par', 'signe_le']);
        });
    }
};