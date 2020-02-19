<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class KitchenSupplier extends Model
{
    use SoftDeletes;
    protected $fillable = ['supplier_name_ar', 'supplier_name_en', 'supplier_address', 'supplier_phone', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
