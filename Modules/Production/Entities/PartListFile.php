<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Management\Entities\User;

class PartListFile extends Model
{
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
