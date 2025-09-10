<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UserScope implements Scope
{
    /**
     * Aplica o scope a uma determinada consulta do Eloquent.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Se houver um usuário autenticado, adiciona a condição WHERE
        if (Auth::hasUser()) {
            $builder->where($model->getTable() . '.user_id', Auth::id());
        }
    }
}
