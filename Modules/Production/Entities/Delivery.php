<?php

namespace Modules\Production\Entities;
use App\AccessoryStore4;
use App\Models\Store4\MetalAllocation;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalAllocation;
use App\Models\Store4\NonMetalOut;
use Illuminate\Support\Facades\DB;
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
    protected $connection = 'mysql';
    protected $table ='deliveries';

    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function packing()
    {
        return $this->belongsToMany(Packing::class,'delivery_packing')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
//    public function pieces()
//    {
//        return $this->belongsToMany(Piece::class,'delivery_piece')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
//    }

//    public function metalItems()
//    {
//        $database = $this->getConnection()->getDatabaseName();
//        return $this->belongsToMany(MetalOut::class,$database.'.delivery_accessories','delivery_id','accessory_id')
//            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Metal');
//    }

//    public function nonMetalItems()
//    {
//        $database = $this->getConnection()->getDatabaseName();
//        return $this->belongsToMany(NonMetalOut::class,$database.'.delivery_accessories','delivery_id','accessory_id')
//            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Non Metal');
//    }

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
