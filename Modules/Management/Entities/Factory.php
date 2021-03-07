<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Factory extends Model
{
    protected $fillable = [];

    public function areas()
    {
        return $this -> hasMany(Area::class , 'factory_id');
    }
}
