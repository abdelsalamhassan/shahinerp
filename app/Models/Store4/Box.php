<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Box
 *
 * @property int $id
 * @property string $box_number
 * @property int $shelf_id
 * @property string $weight
 *
 * @package App\Models\Base
 */
class Box extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'boxes';
	public $timestamps = false;

	protected $casts = [
		'shelf_id' => 'int'
	];
}
