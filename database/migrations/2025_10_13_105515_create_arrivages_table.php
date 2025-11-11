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
        Schema::create('arrivages', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();   
            $table->string('derogationId')->nullable();   
            $table->string('quantite')->nullable();   
            $table->string('etat')->nullable();   
            $table->string('lotVendeur')->nullable();   
            $table->string('eclosion')->nullable();   
            $table->string('userId')->nullable();   
            $table->string('quantiteNMP')->nullable();   
            $table->string('status')->nullable();   
            $table->string('deleted_at')->nullable();   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrivages');
    }
};
