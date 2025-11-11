<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; 
use App\Models\Produit;
use App\Models\EtatMEP;

class MiseEnPlace extends Model
{
    
        public function user()
    {
        return $this->belongsTo(User::class, 'userId')->first(); // clé étrangère
    }
        public function produit()
    {
        return $this->belongsTo(Produit::class, 'produitId')->first(); // clé étrangère
    }
    
        public function centreElevage()
    {
        return $this->belongsTo(CentreElevage::class, 'couvoirId')->first(); // clé étrangère
    }
    
     public function client()
    {
        return $this->belongsTo(Client::class, 'clientId')->first(); // clé étrangère
    }
    
    public function arrivage()
    { 
        return $this->belongsTo(Arrivage::class, 'arrivageId')->first(); // clé étrangère 
    }

    public function generation()
    { 
        return $this->belongsTo(generation::class, 'generationId')->first(); // clé étrangère 
    }
        public function etat()
    { 
        return $this->belongsTo(EtatMEP::class, 'etatId')->first(); // clé étrangère 
    }



}
