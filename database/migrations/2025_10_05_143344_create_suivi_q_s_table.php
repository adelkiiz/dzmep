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
        Schema::create('suivi_q_s', function (Blueprint $table) {
            $table->id();
            $table->string('miseEnPlaceId')->nullable();       
            $table->date('date')->nullable(); 
            $table->string('quantite')->nullable(); 
            $table->string('maladieId')->nullable(); 
            $table->string('typeActionId')->nullable(); 
            $table->string('vaccinationId')->nullable(); 
            $table->string('detail')->nullable(); 
            $table->string('fichier')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suivi_q_s');
    }
};
