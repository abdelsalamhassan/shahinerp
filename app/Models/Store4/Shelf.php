<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Shelf
 *
 * @property int $id
 * @property string $shelf_number
 * @property int $location
 * @property int $section
 * @property string $volume
 *
 * @package App\Models\Base
 */
class Shelf extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'shelves';
	public $timestamps = false;

	protected $casts = [
		'location' => 'int',
		'section' => 'int'
	];
}
