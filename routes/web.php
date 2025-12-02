<?php

 use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController; // 💡 AJOUT 1 : Importez le PatientController
use App\Http\Controllers\AdmissionController; // Importez le AdmissionController (pour l'étape suivante)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // 💡 AJOUT 2 : Routes pour la Gestion Administrative du Patient (GAP)
    Route::resource('patients', PatientController::class); 
    
    // Routes d'Admissions (imbriquées) - pour l'étape suivante
    Route::resource('patients.admissions', AdmissionController::class);

});

require __DIR__.'/auth.php';
