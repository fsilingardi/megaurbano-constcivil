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
        Schema::table('orcamento_itens', function (Blueprint $table) {
            // Adiciona a nova coluna para guardar o custo da composição no momento da criação.
            $table->decimal('custo_unitario_congelado', 10, 2)->after('quantidade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orcamento_itens', function (Blueprint $table) {
            $table->dropColumn('custo_unitario_congelado');
        });
    }
};
