<?php

namespace Modules\Production\Entities;

use App\Models\Store4\MetalContent;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalContent;
use App\Models\Store4\NonMetalOut;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\User;
use Modules\production\Entities\Job;
use Modules\Vms\Entities\vehicle;
use Modules\Vms\Entities\vehicleDriver;



class Retrieve extends Model
{
    use softDeletes;
    protected $guarded = [];
    protected $connection = 'mysql';
    protected $table ='retrieves';

    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function metalItems()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(MetalContent::class,$database.'.accessory_retrieves','retrieve_id','accessory_id')
            ->withTimestamps()->withPivot(['id','retrieve_quantity','item_type','retrieve_quantity','qc_status_id'])->wherePivot('deleted_at',null)->wherePivot('item_type','Metal');
    }

    public function nonMetalItems()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(NonMetalContent::class,$database.'.accessory_retrieves','retrieve_id','accessory_id')
            ->withTimestamps()->withPivot(['id','retrieve_quantity','item_type','retrieve_quantity','qc_status_id'])->wherePivot('deleted_at',null)->wherePivot('item_type','Non Metal');
    }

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
