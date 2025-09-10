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
        Schema::create('plans', function (Blueprint $table) {
            $table->id('id_plan');
            $table->string('name'); // Ex: "Mensal", "Trimestral", "Anual"
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 10, 2); // Preço base mensal
            $table->integer('duration_in_months'); // Duração em meses (1, 3, 12)
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->boolean('is_active')->default(true); // Para ativar ou desativar planos
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
