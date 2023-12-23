<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\Retrieve;

/**
 * Class MetalOut
 *
 * @property int $id
 * @property int $pro_id
 * @property int $blk_id
 * @property string|null $attachment
 * @property Carbon $update_date
 * @property string|null $notes
 * @property string $created_by
 * @property Carbon $create_date
 * @property Carbon|null $entry_date
 * @property int $project_number
 * @property int $count_of_pro
 * @property int $driver_id
 * @property int $machine_id
 * @property string|null $barcode
 *
 * @package App\Models\Base
 */
class MetalOut extends Model
{
    use ReadOnlyTrait;
	protected $connection = 'mysql3';
	protected $table = 'metal_out';
    protected $guarded = [];
    const CREATED_AT = 'create_date';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'blk_id' => 'int',
		'project_number' => 'int',
		'count_of_pro' => 'int',
		'driver_id' => 'int',
		'machine_id' => 'int',
		'update_date'=>'datetime',
		'create_date'=>'datetime',
		'entry_date'=>'date'
	];


    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function product(){
        return $this->belongsTo(ProductsContent::class, 'pro_id');
    }

    public function packings()
    {
        return $this->setConnection('mysql')->belongsToMany(Packing::class,$this->getConnection('mysql')->getDatabaseName().'.accessory_packing','accessory_id','packing_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

    public function deliveries()
    {
        return $this->setConnection('mysql')->belongsToMany(Delivery::class,$this->getConnection('mysql')->getDatabaseName().'.delivery_accessories','accessory_id','delivery_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
//    public function retrieves()
//    {
//        return $this->setConnection('mysql')->belongsToMany(Retrieve::class,$this->getConnection('mysql')->getDatabaseName().'.accessory_retrieves','accessory_id','retrieve_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
//    }
//    public function qcStatus()
//    {
//        return $this->setConnection('mysql')->belongsToMany(QcStatus::class,$this->getConnection('mysql')->getDatabaseName().'.delivery_accessories','accessory_id','qc_status_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
//    }




}
