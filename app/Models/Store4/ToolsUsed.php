<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ToolsUsed
 *
 * @property int $id
 * @property int $pro_id
 * @property Carbon $update_date
 * @property string|null $notes
 * @property string $created_by
 * @property Carbon $create_date
 * @property Carbon|null $entry_date
 * @property string $status
 * @property int $last_out_id
 * @property bool $moved
 * @property int $shelf_id
 * @property int $box_id
 *
 * @package App\Models\Base
 */
class ToolsUsed extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'tools_used';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int',
		'last_out_id' => 'int',
		'moved' => 'bool',
		'shelf_id' => 'int',
		'box_id' => 'int'
	];

	protected $dates = [
		'update_date',
		'create_date',
		'entry_date'
	];
}
