<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ToolsInfo
 *
 * @property int $id
 * @property int $in_id
 * @property int $out_id
 * @property int $count_of_pro
 * @property Carbon $created
 *
 * @package App\Models\Base
 */
class ToolsInfo extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'tools_info';
	public $timestamps = false;

	protected $casts = [
		'in_id' => 'int',
		'out_id' => 'int',
		'count_of_pro' => 'int'
	];

	protected $dates = [
		'created'
	];
}
