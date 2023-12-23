<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store3;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\Retrieve;

/**
 * Class BoardOut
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
 * @property string $driver_info
 * @property string $car_number
 * @property string|null $barcode
 * @property string $delivery_note
 * @property string $transport_company
 *
 * @package App\Models\Store3
 */
class BoardOut extends Model
{
    use ReadOnlyTrait;
	protected $table = 'board_out';
	public $timestamps = false;
    protected $connection = 'mysql4';
    protected $guarded = [];
    const CREATED_AT = 'create_date';

	protected $casts = [
		'pro_id' => 'int',
		'blk_id' => 'int',
		'update_date' => 'datetime',
		'create_date' => 'datetime',
		'entry_date' => 'datetime',
		'project_number' => 'int',
		'count_of_pro' => 'int'
	];


    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function product(){
        return $this->belongsTo(ProductContent::class, 'pro_id');
    }

    public function packings()
    {
        return $this->setConnection('mysql')->belongsToMany(Packing::class,$this->getConnection('mysql')->getDatabaseName().'.sandwich_panel_packing','item_id','packing_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

//    public function deliveries()
//    {
//        return $this->setConnection('mysql')->belongsToMany(Delivery::class,$this->getConnection('mysql')->getDatabaseName().'.delivery_accessories','accessory_id','delivery_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
//    }

}
