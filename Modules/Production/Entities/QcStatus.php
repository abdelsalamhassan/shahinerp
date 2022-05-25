<?php

namespace Modules\Production\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class QcStatus extends Model
{
    protected $fillable = [];

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
}
