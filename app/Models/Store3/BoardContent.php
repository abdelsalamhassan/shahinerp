<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store3;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\readonly\ReadOnlyTrait;
use Modules\Production\Entities\Retrieve;

/**
 * Class BoardContent
 *
 * @property int $id
 * @property int $pro_id
 * @property int $location_id
 * @property int $count_of_pro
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
 * @property float $weight
 *
 * @package App\Models\Store3
 */
class BoardContent extends Model
{
//    use ReadOnlyTrait;
	protected $table = 'board_content';
	public $timestamps = false;
    protected $connection = 'mysql4';
    protected $guarded = [];
    const CREATED_AT = 'create_date';

	protected $casts = [
		'pro_id' => 'int',
		'location_id' => 'int',
		'count_of_pro' => 'int',
		'update_date' => 'datetime',
		'create_date' => 'datetime',
		'project_number' => 'int',
		'moved' => 'bool',
		'entry_date' => 'datetime',
		'weight' => 'float'
	];

    public function product(){
        return $this->belongsTo(ProductContent::class, 'pro_id');
    }

    public function retrieves()
    {
        /*return $this->setConnection('mysql')
            ->belongsToMany(Retrieve::class,$this->getConnection('mysql')
            ->getDatabaseName().'.sandwich_panel_retrieve','retrieve_id','item_id')
            ->withTimestamps()->withPivot('id','retrieve_quantity')->wherePivot('deleted_at',null);*/


        return $this->setConnection('mysql')
            ->belongsToMany(Retrieve::class,$this->getConnection('mysql')->getDatabaseName().'.sandwich_panel_retrieve','item_id','retrieve_id')
            ->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

}
