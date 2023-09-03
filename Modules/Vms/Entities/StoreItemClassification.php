<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreItemClassification extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_classification_ar', 'item_classification_en', 'added_by'];
    protected $appends = ['item_class_name'];


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function itemType(){
        return $this->hasMany(StoreItemType::class,'item_classification_id');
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