<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaxCode extends Model
{
    use SoftDeletes;
    protected $table = "TaxCode";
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
