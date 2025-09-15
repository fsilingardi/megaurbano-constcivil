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
        Schema::table('users', function (Blueprint $table) {
            // Adiciona a nova coluna que guardará a data final do período de teste.
            // `nullable()` significa que usuários antigos ou administradores podem não ter um período de teste.
            // `after('remember_token')` apenas organiza a coluna no banco de dados.
            $table->timestamp('trial_ends_at')->nullable()->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Este método é executado se precisarmos desfazer a migração.
            // Ele simplesmente remove a coluna que criamos.
            $table->dropColumn('trial_ends_at');
        });
    }
};
