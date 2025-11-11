<?php

namespace App\Models;
use App\Models\MiseEnPlace; 
use App\Models\TypeAction; 
use Illuminate\Database\Eloquent\Model;

class SuiviQ extends Model
{
    public function miseEnPlace()
    { 
        return $this->belongsTo(MiseEnPlace::class, 'miseEnPlaceId')->first(); // clé étrangère 
    }

        public function action()
    { 
        return $this->belongsTo(TypeAction::class, 'typeActionId')->first(); // clé étrangère 
    }

}
