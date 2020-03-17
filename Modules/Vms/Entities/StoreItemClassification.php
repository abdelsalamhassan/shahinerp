<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemClassification extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_classification_ar', 'item_classification_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /* Defineing accessors */
    public function getItemClassNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_classification_en;
        }else{
            return $this->item_classification_ar;
        }
    }
    /* End Of Defineing accessors */
}
