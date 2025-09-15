<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon; // Importar a classe Carbon

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that are hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Define a relação: um Utilizador pode ter muitas Subscrições.
     */
    public function subscriptions()
    {
        // Certifique-se de que o namespace para o modelo Subscription está correto
        return $this->hasMany(\App\Models\Subscription::class, 'id_user');
    }

    /**
     * Obtém a subscrição de teste ativa do utilizador.
     */
    public function getTrialSubscription()
    {
        return $this->subscriptions()
                    ->where('status', 'trialing')
                    ->where('expires_at', '>', Carbon::now())
                    ->first();
    }

    /**
     * Verifica se o utilizador está atualmente num período de teste válido.
     * Lógica simplificada e corrigida.
     */
    public function onTrial(): bool
    {
        return $this->getTrialSubscription() !== null;
    }
}

