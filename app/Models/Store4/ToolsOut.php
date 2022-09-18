<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ToolsOut
 *
 * @property int $id
 * @property int $pro_id
 * @property Carbon $update_date
 * @property string|null $notes
 * @property string $created_by
 * @property Carbon $create_date
 * @property Carbon|null $entry_date
 * @property int $project_number
 * @property int $emp_id
 * @property int $last_in_id
 * @property bool $moved
 * @property bool $is_new
 *
 * @package App\Models\Base
 */
class ToolsOut extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'tools_out';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'project_number' => 'int',
		'emp_id' => 'int',
		'last_in_id' => 'int',
		'moved' => 'bool',
		'is_new' => 'bool'
	];

	protected $dates = [
		'update_date',
		'create_date',
		'entry_date'
	];
}
