<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Currency extends Model
{
	use SoftDeletes;
	protected $table = 'currencies';

	protected $fillable = [
		'code_ar',
		'code_en',
		'name_ar',
		'name_en',
		'is_default',
		'created_by',
		'updated_by'
	];


    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
