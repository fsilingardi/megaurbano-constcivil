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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente'); // Chave primária
            $table->unsignedBigInteger('id_empresa'); // ID da construtora
            $table->string('nome_cliente', 255);
            $table->enum('tipo_pessoa', ['Física', 'Jurídica']);
            $table->string('cpf_cnpj', 18)->unique();
            $table->string('email', 255)->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('endereco', 255)->nullable();
            $table->timestamps(); // Colunas created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
