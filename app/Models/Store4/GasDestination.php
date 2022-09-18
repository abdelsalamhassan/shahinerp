<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasDestination
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class GasDestination extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_destination';
	public $timestamps = false;
}
