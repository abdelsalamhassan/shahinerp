<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estimate extends Model
{
    use SoftDeletes;
    protected $table = "Estimate";
    protected $primaryKey = "EstimateID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'EstimateID',
        'Name',
        'Description',
        'EstimateType',
        'UsageEnabled',
        'FittingsMode',
        'FittingsPerWeight',
        'RatePerWeightValue',
        'HoursPerWeightValue',
        'FabricationRatePerHour',
        'DefaultGradeID',
        'Weight',
        'Value',
        'Area',
        'User1',
        'User2',
        'User3',
        'User4',
        'User5',
        'User6',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
        'Version',
        'System',
        'DefaultPriceSourceID',
        'StatusID',
        'AutomaticallyApplyLabourUsage',
        'AssociateFittingsWithItems',
        'CadPath',
        'CamPath',
        'StruWalkerPath',
    ];
}
