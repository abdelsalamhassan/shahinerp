<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaintColor
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class PaintColor extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'paint_color';
	public $timestamps = false;
}
