<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemUnit extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_unit_ar', 'item_unit_en', 'added_by'];
    protected $appends = ['item_unit_name'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /* Defineing accessors */
    public function getItemUnitNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_unit_en;
        }else{
            return $this->item_unit_ar;
        }
    }
    /* End Of Defineing accessors */
}
