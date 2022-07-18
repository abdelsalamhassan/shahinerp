<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $guarded = [];

    public function pieces(){
        return $this->hasMany(Piece::class);
    }
}
