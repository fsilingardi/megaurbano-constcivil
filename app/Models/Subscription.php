<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_subscription';

    protected $fillable = [
        'id_user',
        'id_plan',
        'starts_at',
        'expires_at',
        'status',
    ];

    // Define que uma inscrição pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // Define que uma inscrição pertence a um plano
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'id_plan', 'id_plan');
    }
}
