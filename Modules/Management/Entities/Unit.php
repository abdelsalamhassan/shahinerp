<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class unit extends Model
{
    protected $fillable = ['unit_name','module_id'];

    public function pages(){
    	return $this->hasMany(Page::class);
	}

	public function module(){
        return $this->belongsTo(Module::class);
    }
}
