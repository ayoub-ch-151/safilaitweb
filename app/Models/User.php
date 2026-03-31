<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_COMMERCIAL = 'agent_commercial';
    public const ROLE_LOGISTIQUE = 'agent_logistique';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Laravel uses this only for session storage (must stay 'id').
     * Login lookup by username is done via the credentials array in LoginController.
     */
    public function nomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    public function isCommercial(): bool
    {
        return $this->role === self::ROLE_COMMERCIAL;
    }

    public function isLogistique(): bool
    {
        return $this->role === self::ROLE_LOGISTIQUE;
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'agent_commercial_id');
    }

    public function fichesTournee(): HasMany
    {
        return $this->hasMany(FicheTournee::class, 'agent_logistique_id');
    }
}
