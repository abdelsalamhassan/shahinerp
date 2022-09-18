<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasType
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class GasType extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_types';
	public $timestamps = false;
}
