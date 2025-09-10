<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaInsumo extends Model
{
    use HasFactory;

    /**
     * O nome da tabela associada com o model.
     *
     * @var string
     */
    protected $table = 'categorias_insumos';

    protected $primaryKey = 'id_categoria_insumo';

    protected $fillable = ['nome'];

    public function insumos()
    {
        return $this->hasMany(Insumo::class, 'id_categoria_insumo', 'id_categoria_insumo');
    }
}
