<?php

namespace Modules\Production\Entities;
use App\AccessoryStore4;
use App\Models\Store4\MetalAllocation;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalAllocation;
use App\Models\Store4\NonMetalOut;
use Modules\Production\Entities\Piece;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function pieces()
    {
        return $this->belongsToMany(Piece::class,'delivery_piece')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

    public function metalItems()
    {
        return $this->belongsToMany(MetalOut::class, 'delivery_accessories')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
    public function nonMetalItems()
    {
        return $this->belongsToMany(NonMetalOut::class, 'delivery_accessories')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function vehicleDriver()
    {
        return $this->belongsTo(VehicleDriver::class,'driver_id');
    }


    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }


    public function job(){
        return $this->belongsTo(Job::class,'job_id');
    }

    public function piecesRetrieves()
    {
        return $this->hasMany(PieceRetrieve::class);
    }

//    public function pieces()
//    {
//        return $this->morphedByMany(Piece::class, 'delivery_piece');
//    }



}
