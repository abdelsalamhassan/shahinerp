<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Strumis\Entities\Contract;

class Job extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function contract()
    {
        return $this->belongsTo(Contract::class,'project_id','ContractID');
    }
}
