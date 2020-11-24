<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LookupValue extends Model
{
    use SoftDeletes;
    protected $table = "LookupValue";
    protected $primaryKey = "LookupValueID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'LookupValueID',
        'LookupValueKey',
        'LookupID',
        'Name',
        'Default',
        'System',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
    ];

    public function lookup(){
        return $this->belongsTo(Lookup::class,'LookupID','LookupID');
    }
}
