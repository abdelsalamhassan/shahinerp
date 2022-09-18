<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StationaryOut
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
 * @property int|null $sec_id
 * @property int $count_of_pro
 * @property int|null $emp_id
 * @property int $machine_id
 * @property string|null $barcode
 *
 * @package App\Models\Base
 */
class StationaryOut extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'stationary_out';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'blk_id' => 'int',
		'sec_id' => 'int',
		'count_of_pro' => 'int',
		'emp_id' => 'int',
		'machine_id' => 'int'
	];

	protected $dates = [
		'update_date',
		'create_date',
		'entry_date'
	];
}
