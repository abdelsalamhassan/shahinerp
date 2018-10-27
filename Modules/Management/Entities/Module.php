<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class module extends Model
{
    protected $fillable = ['module_name','module_desc','module_status','module_icon_class'];

    public function units(){
    	return $this->hasMany(Unit::class);
	}
}
