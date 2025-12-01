<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
          $table->id();
        $table->foreignId('patient_id')->constrained('patients');
        $table->dateTime('admission_date');
        $table->dateTime('discharge_date')->nullable(); // Date de sortie (peut être nulle si toujours hospitalisé)
        $table->foreignId('room_id')->constrained('rooms'); // Lit/Chambre attribué
        $table->timestamps();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
