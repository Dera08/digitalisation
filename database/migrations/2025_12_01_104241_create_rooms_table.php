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
        Schema::create('rooms', function (Blueprint $table) {
             $table->id();
        $table->string('room_number')->unique();
        $table->integer('bed_capacity');
        $table->foreignId('service_id')->constrained('services'); // Lien vers le Service
        $table->string('status')->default('Libre'); // Ex: Occupé, Libre, Nettoyage
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
