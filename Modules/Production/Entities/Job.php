<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Strumis\Entities\Contract;

class Job extends Model
{
    protected $guarded = [];

    public function contract()
    {
        return $this->belongsTo(Contract::class,'project_id','ContractID');
    }
}
