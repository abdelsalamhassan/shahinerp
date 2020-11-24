<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $table = "currencies";
    protected $primaryKey = "CurrencyID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";

    protected $fillable = [
        'CurrencyID',
        'Name',
        'Description',
        'UpdatedBy',
        'UpdatedOn',
        'CreatedBy',
        'CreatedOn',
        'Version',
        'System',
    ];
}
