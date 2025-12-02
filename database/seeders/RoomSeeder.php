<?php

namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use App\Models\Room; 
use App\Models\Service; // Assurez-vous d'importer le modèle Service

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les services nécessaires
        $cardio = Service::where('name', 'Cardiologie')->first();
        $urgences = Service::where('name', 'Urgences')->first();

        // 1. Insertion des chambres pour le test
        if ($cardio) {
            Room::create(['room_number' => 'C101', 'bed_capacity' => 2, 'service_id' => $cardio->id, 'status' => 'Libre']);
            Room::create(['room_number' => 'C102', 'bed_capacity' => 1, 'service_id' => $cardio->id, 'status' => 'Libre']);
        }

        if ($urgences) {
            Room::create(['room_number' => 'U001', 'bed_capacity' => 1, 'service_id' => $urgences->id, 'status' => 'Nettoyage']);
            Room::create(['room_number' => 'U002', 'bed_capacity' => 2, 'service_id' => $urgences->id, 'status' => 'Libre']);
        }
        
        $this->command->info('4 chambres de test insérées avec succès.');
    }
}