<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    // Colonnes que nous avons définies
    protected $fillable = [
        'ipu', 'name', 'dob', 'address', 'phone', 'allergies'
    ];

    // L'attribut 'allergies' est un JSON dans la base de données
    protected $casts = [
        'allergies' => 'array',
    ];

    // Un patient a plusieurs rendez-vous
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Un patient a un historique de séjours (Admissions)
    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }
}
 