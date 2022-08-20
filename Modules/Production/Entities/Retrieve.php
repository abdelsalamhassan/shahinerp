<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\production\Entities\Job;
use Modules\Vms\Entities\vehicle;
use Modules\Vms\Entities\vehicleDriver;



class Retrieve extends Model
{
    use softDeletes;
    protected $guarded = [];

    public function job()
    {
        return $this->belongsTo(Job::class,'job_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(vehicle::class,'vehicle_id');
    }

    public function driver()
    {
        return $this->belongsTo(vehicleDriver::class,'driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function piecesRetrieves()
    {
        return $this->hasMany(PieceRetrieve::class);
    }

}
