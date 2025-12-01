<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController; 
use App\Http\Controllers\AdmissionController; // NOUVEAU IMPORT

// ... (routes de connexion et d'inscription)

// Routes accessibles uniquement aux utilisateurs connectés et avec les rôles autorisés
Route::middleware(['auth', 'role:administratif|docteur|infirmier|laborantin'])->group(function () {
    
    // GAP : CRUD des patients (Dossier Administratif)
    Route::resource('patients', PatientController::class);

    // GAP : CRUD des admissions (Séjours et Mouvements)
    // Nous allons utiliser un lien imbriqué pour que l'admission soit toujours liée à un patient
    // Exemple d'URL : /patients/{patient}/admissions/create
    Route::resource('patients.admissions', AdmissionController::class); 

});