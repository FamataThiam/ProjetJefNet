<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class DetailsReservation extends Model
{
    use HasFactory;
    protected $table = 'details_reservation';

    protected $fillable = ['reservation_id', 'service_id', 'prix_service', 'quantite'];

    protected function casts(): array
    {
        return ['prix_service' => 'decimal:2', 'quantite' => 'integer'];
    }

   
    public function montant(): float
    {
        return (float) $this->prix_service * (int) ($this->quantite ?? 1);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}