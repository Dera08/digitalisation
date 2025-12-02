<?php

namespace App\Http\Controllers;
 

use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // Assurez-vous d'utiliser le bon contrôleur de base


class PatientController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ceci est le code minimal pour afficher la vue du formulaire
        // Laravel cherchera le fichier resources/views/patients/create.blade.php
        return view('patients.create'); 
    }

       public function index()
    {
        // Récupère tous les patients pour les afficher
        $patients = Patient::all(); 
        
        // Retourne la vue 'patients.index' en lui passant les données
        return view('patients.index', compact('patients')); 
    }
    
     

   

 
    public function store(Request $request)
    {
        // 1. Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        // 2. Création de l'enregistrement dans la base de données
        Patient::create($validated);

        // 3. Redirection avec un message de succès
        return redirect()->route('patients.index')
                         ->with('success', 'Le patient a été ajouté avec succès !');
    }
     }