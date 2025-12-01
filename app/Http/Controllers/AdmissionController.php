<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient; // Pour récupérer le patient
use App\Models\Room;    // Pour récupérer les lits/chambres disponibles
use App\Models\Service; // Pour l'affichage des services

class AdmissionController extends Controller
{
    /**
     * Affiche le formulaire pour créer une nouvelle admission pour un patient.
     * Le paramètre Patient $patient est automatiquement injecté grâce à la route imbriquée.
     */
    public function create(Patient $patient)
    {
        // 1. Récupérer uniquement les chambres/lits qui ne sont pas occupés
        // (Pour l'instant, on récupère toutes les chambres, nous ajouterons la vérification de statut plus tard)
        $availableRooms = Room::all(); 

        // 2. Transmettre le patient et les chambres à la vue
        return view('admissions.create', compact('patient', 'availableRooms'));
    }

    /**
     * Stocke l'admission d'un nouveau patient.
     */
    public function store(Request $request, Patient $patient)
    {
        // Nous coderons ceci à l'étape suivante.
    }

    // ... les autres méthodes
}