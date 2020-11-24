<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = "addresses";
    protected $primaryKey = "AddressID";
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
    ];
}
