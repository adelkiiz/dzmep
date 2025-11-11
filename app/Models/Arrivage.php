<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Couvoir;
use App\Models\Derogation; 

class Arrivage extends Model
{
     public function couvoir()
    { 
        return $this->hasOne(Couvoir::class, 'id', 'couvoirId')->first();
    }

    public function contrat ()
    { 
        return $this->hasOne(Contrat::class, 'id', 'contratId')->first();
    }
    public function derogation ()
    { 
        return $this->hasOne(Derogation::class, 'id', 'derogationId')->first();
    }
}
