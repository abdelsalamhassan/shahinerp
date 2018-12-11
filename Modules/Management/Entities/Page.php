<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class page extends Model
{
    protected $fillable = ['page_name','page_url','unit_id'];

    public function sections(){
    	return $this->hasMany(Section::class);
	}

	public function unit(){
        return $this->belongsTo(Unit::class);
    }
}
