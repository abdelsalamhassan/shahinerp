<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemLocation extends Model
{
    use SoftDeletes;
    protected $table = "ItemLocation";
    protected $primaryKey = "ItemLocationID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'ItemLocationID',
        'Name',
        'Description',
        'ItemLocationTypeID',
        'ShowinOrdering',
        'CreatedBy',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
        'Version',
        'System',
    ];

    public function locationType(){
        return $this->belongsTo(LookupValue::class,'ItemLocationTypeID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','LOCATIONTYPE');
        });
    }

    public function address(){
        return $this->hasOne(Address::class,'SourceKey','ItemLocationID')->where('AddressSourceTypeID','=',4);
    }
}
