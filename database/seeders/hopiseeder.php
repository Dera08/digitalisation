<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\hopiseeder;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class hopiseeder extends Seeder
 
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Role::truncate();
        Service::truncate();
        User::truncate(); 

        // --- 1. CRÉATION DES RÔLES ET SERVICES ---
        $this->command->info('Création des rôles et des services de l\'hôpital...');
        $roles = ['administratif', 'docteur', 'infirmier', 'patient', 'laborantin'];
        foreach ($roles as $roleName) {
            Role::create(['name' => $roleName]);
        }

        $servicesData = [
            ['name' => 'Administration', 'description' => 'Gestion administrative, facturation, admissions.'],
            ['name' => 'Cardiologie', 'description' => 'Service de soins cardiaques.'],
            ['name' => 'Pédiatrie', 'description' => 'Service de soins pour enfants.'],
            ['name' => 'Urgences', 'description' => 'Service d\'urgences 24/7.'],
            ['name' => 'Gynécologie', 'description' => 'Service de gynécologie et obstétrique.'],
            ['name' => 'Laboratoire', 'description' => 'Analyse des échantillons et résultats.'],
        ];
        Service::upsert($servicesData, ['name'], ['description']);
        
        // Récupération des IDs de tous les services pour les affectations
        $adminService = Service::where('name', 'Administration')->first();
        $cardioService = Service::where('name', 'Cardiologie')->first();
        $pediatrieService = Service::where('name', 'Pédiatrie')->first();
        $urgencesService = Service::where('name', 'Urgences')->first();
        $gynecoService = Service::where('name', 'Gynécologie')->first();
        $laboService = Service::where('name', 'Laboratoire')->first();

        // --- 2. FONCTION UTILITAIRE POUR CRÉER UN UTILISATEUR ---
        // Cette fonction factorise le processus de demande interactive
        $createUser = function ($role, $defaultName, $defaultEmail, $serviceId, $serviceName) {
            $this->command->newLine(); // Saut de ligne
            $this->command->warn("--- Configuration du Compte {$role} ({$serviceName}) ---");

            $name = $this->command->ask("Nom et prénom du {$role}", $defaultName);
            $email = $this->command->ask("Adresse email du {$role}", $defaultEmail);
            $password = $this->command->secret("Mot de passe (min 8 caractères)");
            
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'service_id' => $serviceId ?? null,
            ]);
            $user->assignRole($role); 
            $this->command->info("Compte {$role} créé avec l'email: {$email}");
        };
        
        // --- 3. CRÉATION DES COMPTES INTERACTIFS ---
        
        // 3.1 Administratif (Super Admin)
        $createUser('administratif', 'Super Admin', 'admin@hospitsis.com', $adminService->id, 'Administration');

        // 3.2 Docteur Cardiologie
        $createUser('docteur', 'Dr. Dupont', 'dupont@hospitsis.com', $cardioService->id, 'Cardiologie');

        // 3.3 Docteur Pédiatrie
        $createUser('docteur', 'Dr. Petit', 'pediatrie@hospitsis.com', $pediatrieService->id, 'Pédiatrie');

        // 3.4 Infirmière Urgences
        $createUser('infirmier', 'Inf. Diane', 'urgence@hospitsis.com', $urgencesService->id, 'Urgences');

        // 3.5 Docteur Gynécologie
        $createUser('docteur', 'Dr. Marie', 'gyneco@hospitsis.com', $gynecoService->id, 'Gynécologie');

        // 3.6 Laborantin
        $createUser('laborantin', 'M. Test', 'labo@hospitsis.com', $laboService->id, 'Laboratoire');

        // Réactiver les checks de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->command->newLine();
        $this->command->info('*** Données de base (services et utilisateurs professionnels) installées ! ***');
    }
}