<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Production\Entities\Retrieve;

/**
 * Class MetalContent
 *
 * @property int $id
 * @property int $pro_id
 * @property string|null $barcode
 * @property int $transport_company
 * @property int $count_of_pro
 * @property int $left_here
 * @property int $shelf_id
 * @property int $box_id
 * @property string|null $po_no
 * @property string|null $attachment
 * @property Carbon $update_date
 * @property string|null $notes
 * @property string|null $shipper
 * @property string $created_by
 * @property Carbon $create_date
 * @property int $project_number
 * @property string|null $delivery_note
 * @property string|null $car_number
 * @property string|null $driver_info
 * @property bool $moved
 * @property Carbon|null $entry_date
 * @property string $alpha_code
 * @property string|null $mr_and_ir
 * @property string|null $grn
 *
 * @package App\Models\Base
 */
class MetalContent extends Model
{
    use ReadOnlyTrait;
	protected $connection = 'mysql3';
	protected $table = 'metal_content';
    protected $guarded = [];
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'transport_company' => 'int',
		'count_of_pro' => 'int',
		'left_here' => 'int',
		'shelf_id' => 'int',
		'box_id' => 'int',
		'project_number' => 'int',
		'moved' => 'bool',
        'update_date'=> 'datetime',
        'create_date'=> 'datetime',
        'entry_date'=> 'date'
	];


    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function product(){
        return $this->belongsTo(ProductsContent::class, 'pro_id');
    }

    public function retrieves()
    {
        return $this->setConnection('mysql')->belongsToMany(Retrieve::class,$this->getConnection('mysql')->getDatabaseName().'.accessory_retrieves','accessory_id','retrieve_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
/*
    public function metalOuts(){
        return $this->hasMany(MetalOut::class,'pro_id');
    }

    public function nonMetalOuts(){
        return $this->hasMany(NonMetalOut::class,'pro_id');
    }*/
}
