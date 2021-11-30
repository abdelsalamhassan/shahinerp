<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Modules\Einvoice\Entities\City;

class Country extends Model
{
    //

    public function cities(){
        return $this->hasMany(City::class);
    }
}
