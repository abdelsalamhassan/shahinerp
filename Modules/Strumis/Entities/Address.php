<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;
    protected $table = "Address";
    protected $primaryKey = "AddressID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'AddressID',
        'AddressSourceTypeID',
        'SourceKey',
        'Name',
        'Line1',
        'Line2',
        'Line3',
        'Line4',
        'Postcode',
        'Contact',
        'Telephone',
        'Fax',
        'Mobile',
        'Email',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
    ];
}
