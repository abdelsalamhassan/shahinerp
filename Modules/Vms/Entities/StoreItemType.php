<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemType extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_classification_id', 'item_type_ar', 'item_type_en', 'added_by'];
    protected $appends = ['item_type_name'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function itemClassification(){
        return $this->belongsTo(StoreItemClassification::class,'item_classification_id');
    }

    /* Defineing accessors */
    public function getItemTypeNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_type_en;
        }else{
            return $this->item_type_ar;
        }
    }
    /* End Of Defineing accessors */
}
