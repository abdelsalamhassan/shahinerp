<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsCategory
 *
 * @property int $id
 * @property int $pid
 * @property string $name
 * @property string $path
 *
 * @package App\Models\Base
 */
class ProductsCategory extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'products_categories';
	public $timestamps = false;

	protected $casts = [
		'pid' => 'int'
	];
}
