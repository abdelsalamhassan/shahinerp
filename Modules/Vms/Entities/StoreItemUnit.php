<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemUnit extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_unit_ar', 'item_unit_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
