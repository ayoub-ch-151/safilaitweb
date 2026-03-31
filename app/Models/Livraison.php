<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Livraison extends Model
{
    public const STATUT_PLANIFIEE = 'planifiee';
    public const STATUT_EN_COURS = 'en_cours';
    public const STATUT_LIVREE = 'livree';
    public const STATUT_NON_LIVREE = 'non_livree';
    public const STATUT_REFUSEE = 'refusee';

    protected $fillable = [
        'date_livraison',
        'statut',
        'commande_id',
        'camion_id',
        'tournee_id',
        'chauffeur_id',
        'refus_motif',
    ];

    protected function casts(): array
    {
        return [
            'date_livraison' => 'date',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function camion(): BelongsTo
    {
        return $this->belongsTo(Camion::class);
    }

    public function tournee(): BelongsTo
    {
        return $this->belongsTo(FicheTournee::class, 'tournee_id');
    }

    public function chauffeur(): BelongsTo
    {
        return $this->belongsTo(Chauffeur::class);
    }
}
