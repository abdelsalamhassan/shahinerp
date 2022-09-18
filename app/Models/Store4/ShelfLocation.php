<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ShelfLocation
 *
 * @property int $id
 * @property string|null $name
 *
 * @package App\Models\Base
 */
class ShelfLocation extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'shelf_locations';
	public $timestamps = false;
}
