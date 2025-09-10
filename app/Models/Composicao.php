<?php

namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Composicao extends Model
{
    use HasFactory;

    /**
     * O nome da tabela associada com o model.
     *
     * @var string
     */
    protected $table = 'composicoes';

    /**
     * A chave primária da tabela.
     *
     * @var string
     */
    protected $primaryKey = 'id_composicao';

    /**
     * Os atributos que podem ser atribuídos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nome',
        'unidade_medida',
    ];

    /**
     * O método "booting" do model.
     * Atribui o nosso vigia global automaticamente.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope);
    }

    /**
     * Define a relação muitos-para-muitos com Insumos.
     * Uma Composição tem muitos Insumos.
     */
    public function insumos()
    {
        return $this->belongsToMany(Insumo::class, 'composicao_insumo', 'id_composicao', 'id_insumo')
                    ->withPivot('quantidade');
    }

    /**
     * Define a relação muitos-para-muitos com Orçamentos.
     * Uma Composição pode estar em muitos Itens de Orçamento.
     */
    public function orcamentos()
    {
        return $this->belongsToMany(Orcamento::class, 'orcamento_itens', 'id_composicao', 'id_orcamento')
                    ->withPivot('quantidade');
    }
}