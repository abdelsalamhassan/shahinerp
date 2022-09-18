<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasProductionMachine
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class GasProductionMachine extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_production_machines';
	public $timestamps = false;
}
