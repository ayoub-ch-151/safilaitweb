<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camion extends Model
{
    protected $fillable = [
        'matricule',
        'capacite',
        'etat',
    ];

    protected function casts(): array
    {
        return [
            'capacite' => 'decimal:2',
        ];
    }

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }
}
