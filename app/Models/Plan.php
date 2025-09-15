<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    /**
     * O nome da tabela associada ao modelo.
     *
     * @var string
     */
    protected $table = 'plans';

    /**
     * A chave primária da tabela.
     *
     * @var string
     */
    protected $primaryKey = 'id_plan'; // Ajuste se o nome da sua chave primária for diferente

    /**
     * Os atributos que não são atribuíveis em massa.
     *
     * @var array
     */
    protected $guarded = [];
}
