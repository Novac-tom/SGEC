<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->longText('signature')->nullable();
            $table->unsignedBigInteger('signe_par')->nullable();
            $table->timestamp('signe_le')->nullable();

            $table->foreign('signe_par')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('courriers_entrants', function (Blueprint $table) {
            $table->dropForeign(['signe_par']);
            $table->dropColumn(['signature', 'signe_par', 'signe_le']);
        });
    }
};