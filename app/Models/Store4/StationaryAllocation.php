<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StationaryAllocation
 *
 * @property int $id
 * @property int $pro_id
 * @property int $in_id
 * @property int $count_of_pro
 * @property int $quantity
 * @property Carbon $created
 * @property int|null $sec_id
 * @property bool $history
 * @property int $p_id
 *
 * @package App\Models\Base
 */
class StationaryAllocation extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'stationary_allocation';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'in_id' => 'int',
		'count_of_pro' => 'int',
		'quantity' => 'int',
		'sec_id' => 'int',
		'history' => 'bool',
		'p_id' => 'int'
	];

	protected $dates = [
		'created'
	];
}
