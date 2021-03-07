<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    protected $fillable = [];

    public function factory()
    {
        return $this -> belongsTo(Factory::class , 'factory_id');
    }
}
