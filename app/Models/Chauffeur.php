<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Chauffeur extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'numero_permis',
        'disponible',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'disponible' => 'boolean',
        ];
    }

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }

    public function fichesTournees(): HasMany
    {
        return $this->hasMany(FicheTournee::class);
    }

    public function nomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
