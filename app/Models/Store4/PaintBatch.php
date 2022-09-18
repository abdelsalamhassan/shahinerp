<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaintBatch
 *
 * @property int $id
 * @property string $name
 * @property Carbon $end_date
 *
 * @package App\Models\Base
 */
class PaintBatch extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'paint_batches';
	public $timestamps = false;

	protected $dates = [
		'end_date'
	];
}
