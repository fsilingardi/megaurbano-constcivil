<?php

namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orcamento extends Model
{
    use HasFactory;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id_orcamento';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_obra',
        'user_id',
        'nome',
        'status',
        'percentual_bdi',
        'data_validade', // Adicionado para permitir a gravação em massa
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data_validade' => 'datetime', // Converte a string do DB em um objeto Carbon
    ];

    /**
     * The "booted" method of the model.
     * Applies the global UserScope automatically.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope);
    }

    /**
     * Defines the inverse relationship: an Orcamento belongs to an Obra.
     */
    public function obra()
    {
        return $this->belongsTo(Obra::class, 'id_obra', 'id_obra');
    }

    /**
     * Defines the many-to-many relationship with Composicao (through orcamento_itens table).
     * An Orcamento has many Itens (Composicoes).
     */
    public function itens()
    {
        return $this->belongsToMany(Composicao::class, 'orcamento_itens', 'id_orcamento', 'id_composicao')
                    // Garante que os campos da tabela pivot sejam carregados
                    ->withPivot('quantidade', 'custo_unitario_congelado');
    }
}
