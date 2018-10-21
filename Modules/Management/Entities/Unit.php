<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class unit extends Model
{
    protected $fillable = ['unit_name','module_id','added_by','updated_by','deleted_by'];

    public function pages(){
    	return $this->hasMany(Page::class);
	}
}
