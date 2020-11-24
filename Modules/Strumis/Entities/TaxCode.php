<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class TaxCode extends Model
{
    protected $table = "tax_codes";
    protected $primaryKey = "TaxCodeID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";

    protected $fillable = [
        'TaxCodeID',
        'Name',
        'Description',
        'TaxPercentage',
        'CreatedBy',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
        'Version',
        'ExternalReference',
    ];
}
