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
        Schema::table('obras', function (Blueprint $table) {
            // Tornando os campos opcionais (nullable)
            $table->decimal('area_total_terreno_m2', 10, 2)->nullable()->change();
            $table->decimal('area_util_terreno_m2', 10, 2)->nullable()->change();
            $table->enum('topografia', ['Plano', 'Aclive', 'Declive', 'Irregular'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('obras', function (Blueprint $table) {
            // Desfaz a alteração, tornando-os obrigatórios novamente
            $table->decimal('area_total_terreno_m2', 10, 2)->nullable(false)->change();
            $table->decimal('area_util_terreno_m2', 10, 2)->nullable(false)->change();
            $table->enum('topografia', ['Plano', 'Aclive', 'Declive', 'Irregular'])->nullable(false)->change();
        });
    }
};
