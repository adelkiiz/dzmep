<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeDerogation extends Model
{
   public function fournisseur()
    { 
        return $this->hasOne(Frournisseur::class, 'id', 'fournisseurId')->first();
    }
    public function produit()
    { 
        return $this->hasOne(Produit::class, 'id', 'produitId')->first();
    }
    public function client()
    { 
        return $this->hasOne(Client::class, 'id', 'clientId')->first();
    }
    public function importateur()
    { 
        return $this->hasOne( Importateur::class, 'id', 'importateurId' )->first();
    }
    public function souche()
    { 
        return $this->hasOne( Souche::class, 'id', 'soucheId' )->first();
    }

        public function paysOrigine()
    { 
        return $this->hasOne( Pays::class, 'id', 'paysOrigine' )->first();
    }

       public function paysProvenance()
    { 
        return $this->hasOne( Pays::class, 'id', 'paysProvenance' )->first();
    }

        public function port()
    { 
        return $this->hasOne( Port::class, 'id', 'portId' )->first();
    }

        public function filiere()
    { 
        return $this->hasOne( Filiaire::class, 'id', 'filiereId' )->first();
    }
 
        public function wilaya()
    { 
        return $this->hasOne( Wilaya::class, 'id', 'wilayaQuarentaine' )->first();
    }
        public function type()
    { 
        return $this->hasOne( Type::class, 'id', 'typeId' )->first();
    }
    public function generation()
    {
        return $this->belongsTo(Generation::class, 'id', 'generationId');
    }
    public function generations()
    {
    return $this->hasOne( Generation::class, 'id', 'generationId' )->first();
    }
}
