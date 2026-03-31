<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FicheTournee extends Model
{
    protected $table = 'fiches_tournee';

    protected $fillable = [
        'date_tournee',
        'agent_logistique_id',
        'chauffeur_id',
    ];

    protected function casts(): array
    {
        return [
            'date_tournee' => 'date',
        ];
    }

    public function agentLogistique(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_logistique_id');
    }

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class, 'tournee_id');
    }

    public function chauffeur(): BelongsTo
    {
        return $this->belongsTo(Chauffeur::class);
    }
}
