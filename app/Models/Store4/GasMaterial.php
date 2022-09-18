<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GasMaterial
 *
 * @property int $id
 * @property string $title_ar
 * @property int $supplier_id
 * @property int $gas_type_id
 * @property string $capacity
 *
 * @package App\Models\Base
 */
class GasMaterial extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'gas_materials';
	public $timestamps = false;

	protected $casts = [
		'supplier_id' => 'int',
		'gas_type_id' => 'int'
	];
}
