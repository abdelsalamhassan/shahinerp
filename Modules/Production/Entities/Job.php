<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Strumis\Entities\Contract;
use Modules\production\Entities\Zone;
use Modules\production\Entities\Delivery;
use Modules\production\Entities\Retrieve;
use DateTimeInterface;


class Job extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    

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

    public function packing()
    {
        return $this->hasMany(Packing::class);
    }
    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function retrieves()
    {
        return $this->hasMany(Retrieve::class);
    }
}