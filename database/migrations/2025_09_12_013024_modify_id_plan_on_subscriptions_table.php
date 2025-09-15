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
        Schema::table('subscriptions', function (Blueprint $table) {
            // Altera a coluna id_plan para permitir valores nulos (nullable)
            // O método change() modifica uma coluna existente.
            $table->unsignedBigInteger('id_plan')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // Se precisarmos de reverter, voltamos a tornar a coluna obrigatória.
            $table->unsignedBigInteger('id_plan')->nullable(false)->change();
        });
    }
};
    
