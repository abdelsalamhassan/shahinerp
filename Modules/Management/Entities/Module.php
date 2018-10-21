<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class module extends Model
{
    protected $fillable = ['module_name','added_by','updated_by','deleted_by'];

    public function units(){
    	return $this->hasMany(Unit::class);
	}
}
