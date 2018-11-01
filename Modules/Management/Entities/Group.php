<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class group extends Model
{
    protected $fillable = ['group_name','group_desc'];

    public function users(){
    	return $this->belongsToMany('App\User')->withTimestamps();
	}
}
