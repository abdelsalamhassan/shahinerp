<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Zone extends Model
{
    use SoftDeletes;
    protected $guarded = [];


    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function buildings()
    {
        return $this->hasMany(Building::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }
}
