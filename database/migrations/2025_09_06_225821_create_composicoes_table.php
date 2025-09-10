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
        Schema::create('composicoes', function (Blueprint $table) {
            $table->id('id_composicao');
            $table->unsignedBigInteger('id_empresa');
            $table->string('nome'); // Ex: "Alvenaria de Vedação"
            $table->string('unidade_medida'); // Ex: "m²", "m³", "un"
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('composicoes');
    }
};
