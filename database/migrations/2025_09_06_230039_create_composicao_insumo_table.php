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
        Schema::create('composicao_insumo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_composicao')->constrained('composicoes', 'id_composicao')->cascadeOnDelete();
            $table->foreignId('id_insumo')->constrained('insumos', 'id_insumo')->cascadeOnDelete();
            $table->decimal('quantidade', 10, 4); // Quantidade do insumo na composição
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('composicao_insumo');
    }
};
