<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasState
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class GasState extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_state';
	public $timestamps = false;
}
