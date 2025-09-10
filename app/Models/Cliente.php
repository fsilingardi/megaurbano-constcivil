<?php

namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'user_id',
        'nome_cliente',
        'tipo_pessoa',
        'cpf_cnpj',
        'email',
        'telefone',
        'endereco',
    ];

    /**
     * O "booting" method do model.
     * Atribui o nosso vigia global automaticamente.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope);
    }

    public function obras()
    {
        return $this->hasMany(Obra::class, 'id_cliente', 'id_cliente');
    }
}
