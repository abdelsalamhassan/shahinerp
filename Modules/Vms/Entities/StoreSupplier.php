<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreSupplier extends Model
{
    protected $fillable = ['supplier_name_ar', 'supplier_name_en', 'supplier_address', 'supplier_phone', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
