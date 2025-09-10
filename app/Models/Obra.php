<?php

namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obra extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_obra';

    protected $fillable = [
        'user_id',
        'id_cliente',
        'nome_obra',
        'endereco_completo',
        'cidade',
        'estado',
        'cep',
        'area_total_terreno_m2',
        'area_util_terreno_m2',
        'area_construida_inicial_m2',
        'area_construida_final_m2',
        'valor_imovel_terreno',
        'topografia',
        'status_obra',
        'data_inicio_prevista',
        'data_termino_prevista',
    ];

    /**
     * O "booting" method do model.
     * Atribui o nosso vigia global automaticamente.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function orcamentos()
    {
        return $this->hasMany(Orcamento::class, 'id_obra', 'id_obra');
    }
}

