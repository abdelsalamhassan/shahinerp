<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
	protected $table = 'countries';
    protected $fillable = ['country_name_ar','country_name_en'];
	
	public function user(){
		return $this->belongsTo('App\User');
	}
}
