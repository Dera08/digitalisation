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
        Schema::create('appointments', function (Blueprint $table) {
             $table->id();
        $table->foreignId('patient_id')->constrained('patients');
        $table->foreignId('doctor_id')->nullable()->constrained('users'); // Le Docteur est un User 
        $table->dateTime('date_time');
        $table->string('status')->default('scheduled'); // Ex: scheduled, confirmed, cancelled, completed 
        $table->boolean('is_recurring')->default(false);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment');
    }
};
