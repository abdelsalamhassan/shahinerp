<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasSupplier
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class GasSupplier extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_suppliers';
	public $timestamps = false;
}
