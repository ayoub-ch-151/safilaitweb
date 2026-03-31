<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    public const STATUT_ATTENTE = 'en_attente';
    public const STATUT_VALIDEE = 'validee';
    public const STATUT_REFUSEE = 'refusee';
    public const STATUT_ANNULEE = 'annulee';

    protected $fillable = [
        'date_commande',
        'statut',
        'montant_total',
        'client_id',
        'agent_commercial_id',
    ];

    protected function casts(): array
    {
        return [
            'date_commande' => 'date',
            'montant_total' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function agentCommercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_commercial_id');
    }

    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
            ->withPivot('quantite')
            ->withTimestamps();
    }

    public function livraison(): HasOne
    {
        return $this->hasOne(Livraison::class);
    }

    public function recalculerMontantTotal(): void
    {
        $this->load('produits');
        $total = $this->produits->sum(fn ($p) => $p->prix_unitaire * $p->pivot->quantite);
        $this->update(['montant_total' => $total]);
    }

    /**
     * Affichage jj/mm/aaaa à partir de la date calendaire en base (évite les décalages fuseau sur colonne DATE).
     */
    public function dateCommandeFormatee(): string
    {
        $raw = $this->getRawOriginal('date_commande');
        if (is_string($raw) && preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $raw, $m)) {
            return "{$m[3]}/{$m[2]}/{$m[1]}";
        }

        if ($this->date_commande instanceof \Carbon\CarbonInterface) {
            return $this->date_commande->format('d/m/Y');
        }

        return '';
    }
}
