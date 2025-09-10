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
        Schema::create('insumos', function (Blueprint $table) {
            $table->id('id_insumo');
            $table->foreignId('id_categoria_insumo')->constrained('categorias_insumos', 'id_categoria_insumo');
            $table->unsignedBigInteger('id_empresa'); // Para nossa lógica multiempresa
            $table->string('nome');
            $table->string('unidade_medida'); // Ex: 'm²', 'kg', 'un', 'h' (hora)
            $table->decimal('preco_unitario', 10, 2);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
