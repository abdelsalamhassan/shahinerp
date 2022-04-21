<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class TeklaFile extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function records(){
        return $this->hasMany(TeklaRecord::class,'file_id');
    }
}
