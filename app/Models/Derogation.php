<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Derogation extends Model
{
    public function dempandeDerogation()
    { 
        return $this->hasOne( DemandeDerogation::class, 'id', 'demandeId' )->first();
    }

}
