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
    Schema::create('obras', function (Blueprint $table) {
        $table->id('id_obra'); // Chave primária

        // --- Chaves Estrangeiras ---
        $table->unsignedBigInteger('id_empresa'); // ID da construtora (empresa do sistema)
        $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente'); // Ligação com a tabela de clientes

        // --- Dados da Obra ---
        $table->string('nome_obra');
        $table->string('endereco_completo');
        $table->string('cidade', 100);
        $table->char('estado', 2);
        $table->string('cep', 9);

        // --- Detalhes Técnicos do Terreno/Imóvel ---
        $table->decimal('area_total_terreno_m2', 10, 2);
        $table->decimal('area_util_terreno_m2', 10, 2);
        $table->decimal('area_construida_inicial_m2', 10, 2)->default(0.00);
        $table->decimal('area_construida_final_m2', 10, 2)->nullable();
        $table->decimal('valor_imovel_terreno', 12, 2)->nullable();
        $table->enum('topografia', ['Plano', 'Aclive', 'Declive', 'Irregular']);

        // --- Gestão do Projeto ---
        $table->enum('status_obra', ['Em Orçamento', 'Aprovada', 'Em Andamento', 'Pausada', 'Concluída', 'Cancelada']);
        $table->date('data_inicio_prevista')->nullable();
        $table->date('data_termino_prevista')->nullable();

        $table->timestamps(); // Colunas created_at e updated_at
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obras');
    }
};
