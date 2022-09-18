<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class StoreContent
 *
 * @property int $id
 * @property int $pro_id
 *
 * @package App\Models\Base
 */
class StoreContent extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'store_content';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int'
	];
}
