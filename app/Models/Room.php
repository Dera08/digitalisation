<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
 {
    protected $fillable = ['room_number', 'bed_capacity', 'service_id', 'status'];

    // Une chambre appartient à un service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
    
    // Une chambre a plusieurs admissions historiques (ou en cours)
    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }
}