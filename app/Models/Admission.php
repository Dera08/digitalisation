<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
 protected $fillable = ['patient_id', 'admission_date', 'discharge_date', 'room_id'];

    // Un séjour appartient à un patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Un séjour est effectué dans une chambre/lit
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
 