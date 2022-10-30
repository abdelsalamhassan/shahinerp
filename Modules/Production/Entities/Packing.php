<?php

namespace Modules\Production\Entities;

use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\User;

class Packing extends Model
{
//    use HasFactory;
//    protected static function newFactory()
//    {
//        return \Modules\Production\Database\factories\PackingFactory::new();
//    }

    use SoftDeletes;
    protected $guarded = [];
    protected $connection = 'mysql';
    protected $table ='packings';

    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function pieces()
    {
        return $this->belongsToMany(Piece::class,'packing_pieces')->withTimestamps()->withPivot(['id' , 'packing_id','piece_id'])->wherePivot('deleted_at',null);
    }

    public function metalItems()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(MetalOut::class,$database.'.accessory_packing','packing_id','accessory_id')
            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Metal');
    }

    public function nonMetalItems()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(NonMetalOut::class,$database.'.accessory_packing','packing_id','accessory_id')
            ->withTimestamps()->withPivot(['id','issue_quantity','item_type','qc_status_id','accessory_qc_check_by'])->wherePivot('deleted_at',null)->wherePivot('item_type','Non Metal');
    }
//    public function sandwichPanel()
//    {
//        $database = $this->getConnection()->getDatabaseName();
//        return $this->belongsToMany(::class,$database.'.sandwich_panel_packing','packing_id','item_id')
//            ->withTimestamps()->withPivot(['id','issue_quantity','qc_status_id','item_qc_check_by'])->wherePivot('deleted_at',null);
//    }

    public function storing()
    {
        return $this->hasMany(Storing::class , 'packing_id');
    }


    public function deliveries()
    {
        return $this->belongsToMany(Delivery::class,'delivery_packing')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }


    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function job(){
        return $this->belongsTo(Job::class,'job_id');
    }
}
