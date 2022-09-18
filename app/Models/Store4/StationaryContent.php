<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StationaryContent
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
 * @property int|null $sec_id
 * @property string|null $delivery_note
 * @property int|null $emp_id
 * @property string|null $driver_info
 * @property bool $moved
 * @property Carbon|null $entry_date
 * @property string $alpha_code
 * @property string|null $mr_and_ir
 * @property string|null $grn
 *
 * @package App\Models\Base
 */
class StationaryContent extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'stationary_content';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'transport_company' => 'int',
		'count_of_pro' => 'int',
		'left_here' => 'int',
		'shelf_id' => 'int',
		'box_id' => 'int',
		'sec_id' => 'int',
		'emp_id' => 'int',
		'moved' => 'bool'
	];

	protected $dates = [
		'update_date',
		'create_date',
		'entry_date'
	];
}
