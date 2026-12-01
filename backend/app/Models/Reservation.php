<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use App\Models\Concerns\DiffuseEnDirect;

class Reservation extends Model
{
    use HasFactory, HasUuids, DiffuseEnDirect;

    protected $fillable = [
        'membre_id', 'profil_professionnel_id', 'demande_service_id',
        'date_prevue', 'heure_prevue', 'adresse_intervention', 'prix_final', 'statut_id',
        'date_confirmation', 'date_annulation', 'raison_annulation',
    ];

    protected string $ressourceTempsReel = 'reservations';

    public function membresConcernes(): array
    {
        return [$this->client?->id, $this->prestataire?->membre_id];
    }

    protected function casts(): array
    {
        return [
            'date_prevue'       => 'date',
            'prix_final'        => 'decimal:2',
            'date_confirmation' => 'datetime',
            'date_annulation'   => 'datetime',
        ];
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    
    public function client(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }


    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(ProfilProfessionnel::class, 'profil_professionnel_id');
    }


    public function demande(): BelongsTo
    {
        return $this->belongsTo(DemandeService::class, 'demande_service_id');
    }

    public function statut(): BelongsTo
    {
        return $this->belongsTo(CodeList::class, 'statut_id');
    }


    public function estDirecte(): bool
    {
        return $this->demande_service_id === null;
    }

        
        public function details(): HasMany
        {
            return $this->hasMany(DetailsReservation::class);
        }

        
        /**
         * Ajoute un service à la réservation. Le couple (réservation, service) est unique :
         * si le service est déjà présent, on augmente la quantité de sa ligne au lieu
         * d'en créer une deuxième.
         */
        public function ajouterService(Service $service, int $quantite = 1, ?float $prix = null): DetailsReservation
        {
            $ligne = $this->details()->firstOrNew(['service_id' => $service->id]);

            if ($ligne->exists) {
                $ligne->quantite += $quantite;
            } else {
                $ligne->prix_service = $prix ?? $service->prix;   // prix négocié (demande) ou prix du service
                $ligne->quantite     = $quantite;
            }

            if ($ligne->quantite > DetailsReservation::QUANTITE_MAX) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantites' => 'La quantité ne peut pas dépasser ' . DetailsReservation::QUANTITE_MAX . '.',
                ]);
            }

            $ligne->save();

            return $ligne;
        }

        public function calculerPrixTotal(): float
        {
            return (float) $this->details()->sum(DB::raw('prix_service * quantite'));
        }

        public function rapport(): HasOne
        {
            return $this->hasOne(RapportPrestation::class);
        }

        public function avis(): HasOne
            {
                return $this->hasOne(Avis::class);
            }

            public function paiements(): HasMany
        {
            return $this->hasMany(Paiement::class);
        }


                public function membre(): \Illuminate\Database\Eloquent\Relations\BelongsTo
        {
            return $this->belongsTo(Membre::class);
        }
}