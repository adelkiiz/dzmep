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
        Schema::create('mise_en_places', function (Blueprint $table) {
            $table->id();
            $table->integer('quantite')->nullable();
            $table->integer('quantiteClient')->nullable();
            $table->integer('quantiteRestante')->nullable(); 
            $table->string('clientId')->nullable();
            $table->string('importateurId')->nullable();
            $table->string('couvoirId')->nullable();
            $table->string('userId')->nullable();  
            $table->string('arrivageId')->nullable();
            $table->date('date')->nullable();
            $table->string('repro')->nullable();  
            $table->string('statusClient')->nullable();
            $table->date('dateClient')->nullable(); 
            $table->string('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mise_en_places');
    }
};
