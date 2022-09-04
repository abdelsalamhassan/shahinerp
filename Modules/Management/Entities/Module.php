<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use SoftDeletes;
    protected $fillable = ['module_name','module_desc','module_status','module_icon_class'];

    public function units(){
    	return $this->hasMany(Unit::class);
	}
}
