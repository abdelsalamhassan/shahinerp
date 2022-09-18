<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class GasOutTransaction
 *
 * @property int $id
 * @property int $gas_id
 * @property float $quantity
 * @property int $gas_from
 * @property int $gas_state
 * @property string $attachment
 * @property Carbon $created
 * @property string $created_by
 * @property string $updated_by
 * @property Carbon $updated
 * @property int|null $production_machines
 * @property int|null $project_name
 * @property int|null $employee_id
 * @property string $location
 *
 * @package App\Models\Base
 */
class GasOutTransaction extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_out_transactions';
	public $timestamps = false;

	protected $casts = [
		'gas_id' => 'int',
		'quantity' => 'float',
		'gas_from' => 'int',
		'gas_state' => 'int',
		'production_machines' => 'int',
		'project_name' => 'int',
		'employee_id' => 'int'
	];

	protected $dates = [
		'created',
		'updated'
	];
}
