<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wilaya;


class CentreElevage extends Model
{
       public function wilayas()
    { 
        return $this->hasOne(Wilaya::class, 'id', 'wilayaId')->first();
    }
}
