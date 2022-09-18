<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class GasInTransaction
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
 *
 * @package App\Models\Base
 */
class GasInTransaction extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_in_transactions';
	public $timestamps = false;

	protected $casts = [
		'gas_id' => 'int',
		'quantity' => 'float',
		'gas_from' => 'int',
		'gas_state' => 'int'
	];

	protected $dates = [
		'created',
		'updated'
	];
}
