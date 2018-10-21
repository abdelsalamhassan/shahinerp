<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class page extends Model
{
    protected $fillable = ['page_name','unit_id','added_by','updated_by','deleted_by'];

    public function sections(){
    	return $this->hasMany(Section::class);
	}
}
