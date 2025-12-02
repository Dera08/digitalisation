<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient; // Pour récupérer le patient
use App\Models\Room;    // Pour récupérer les lits/chambres disponibles
use App\Models\Service; // Pour l'affichage des services

class AdmissionController extends Controller
{
    /**
     * Stocke l'admission d'un nouveau patient.
     * @param Request $request
     * @param Patient $patient - Le patient est automatiquement récupéré par la route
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
        // 1. Validation des données
        $request->validate([
            // Vérifie que l'ID de la chambre existe dans la table 'rooms'
            'room_id' => 'required|exists:rooms,id', 
            // Vérifie que la date est valide et qu'elle n'est pas dans le futur lointain
            'admission_date' => 'required|date|before_or_equal:now', 
        ]);

        // 2. Vérification: Le patient a-t-il déjà une admission active (sans discharge_date) ?
        // Pour éviter les incohérences, un patient ne devrait pas avoir deux admissions actives.
        $activeAdmission = Admission::where('patient_id', $patient->id)
                                    ->whereNull('discharge_date')
                                    ->first();
        
        if ($activeAdmission) {
            return back()->withInput()->withErrors(['patient_id' => 'Ce patient est déjà enregistré comme ADMIS (Admission ID: ' . $activeAdmission->id . '). Vous devez le faire SORTIR avant une nouvelle admission.']);
        }

        // 3. Création de la nouvelle Admission
        Admission::create([
            'patient_id' => $patient->id,
            'room_id' => $request->room_id,
            'admission_date' => $request->admission_date,
            // 'discharge_date' reste NULL car le patient vient d'être admis.
        ]);

        // [ACTION FUTURE] : Il faudrait ici mettre à jour le statut du lit/chambre (Room) à "Occupé". 
        // Nous le ferons lorsque nous coderons la gestion des lits/chambres (Section 4.1 du CDC)[cite: 47, 51].

        // 4. Redirection vers la liste des patients (ou le nouveau dossier d'admission)
        return redirect()->route('patients.show', $patient)
                         ->with('success', 'Admission du patient ' . $patient->name . ' (IPU: ' . $patient->ipu . ') confirmée avec succès.');
    }

    // ... les autres méthodes (show, edit, etc.)
}
 