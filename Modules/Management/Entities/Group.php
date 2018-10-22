<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class group extends Model
{
    protected $fillable = ['group_name','group_desc','added_by','updated_by','deleted_by'];

    public function users(){
    	return $this->belongsToMany('App\User')->withTimestamps();
	}
}
