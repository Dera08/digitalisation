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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
        $table->string('ipu')->unique(); // Identifiant Patient Unique (IPU) [cite: 44]
        $table->string('name');
        $table->date('dob'); // Date of Birth (Date de naissance)
        $table->string('address')->nullable();
        $table->string('phone')->nullable();
        // Utilisation de JSON pour les allergies (modélisation simple) 
        $table->json('allergies')->nullable(); 
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient');
    }
};
