<?php

namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_insumo';

    protected $fillable = [
        'id_categoria_insumo',
        'user_id',
        'nome',
        'unidade_medida',
        'preco_unitario',
    ];

    /**
     * O "booting" method do model.
     * Atribui o nosso vigia global automaticamente.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope);
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaInsumo::class, 'id_categoria_insumo', 'id_categoria_insumo');
    }

    public function composicoes()
    {
        return $this->belongsToMany(Composicao::class, 'composicao_insumo', 'id_insumo', 'id_composicao')
                    ->withPivot('quantidade');
    }
}