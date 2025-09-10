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
        Schema::create('orcamentos', function (Blueprint $table) {
            $table->id('id_orcamento');
            $table->foreignId('id_obra')->constrained('obras', 'id_obra')->cascadeOnDelete();
            $table->unsignedBigInteger('id_empresa');
            $table->string('nome'); // Ex: "Orçamento Inicial v1.0"
            $table->string('status')->default('Em Elaboração'); // Ex: Em Elaboração, Apresentado, Aprovado
            $table->decimal('percentual_bdi', 5, 2)->default(25.00);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orcamentos');
    }
};
