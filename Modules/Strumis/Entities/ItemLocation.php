<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class ItemLocation extends Model
{
    protected $table = "item_locations";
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
}
