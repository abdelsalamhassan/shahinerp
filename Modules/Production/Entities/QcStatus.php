<?php

namespace Modules\Production\Entities;

use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Production\Entities\Piece;
use Illuminate\Database\Eloquent\Model;

class QcStatus extends Model
{
    //protected $fillable = [];
    use SoftDeletes;
    protected $guarded = [];
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function pieces(){
        return $this->hasMany(Piece::class);
    }

//
//    public function metalItems()
//    {
//        $database = $this->getConnection()->getDatabaseName();
//        return $this->belongsToMany(MetalOut::class,$database.'.delivery_accessories','accessory_id','qc_status_id')
//            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Metal');
//    }
//    public function nonMetalItems()
//    {
//        $database = $this->getConnection()->getDatabaseName();
//        return $this->belongsToMany(NonMetalOut::class,$database.'.delivery_accessories','accessory_id','qc_status_id')
//            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Non Metal');
//    }
}
