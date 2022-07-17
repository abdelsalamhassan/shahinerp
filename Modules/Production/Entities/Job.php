<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Strumis\Entities\Contract;
use Modules\production\Entities\Zone;
use Modules\production\Entities\Delivery;

class Job extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function contract()
    {
        return $this->belongsTo(Contract::class,'project_id','ContractID');
    }

    public function zones(){
        return $this->hasMany(Zone::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }
}
