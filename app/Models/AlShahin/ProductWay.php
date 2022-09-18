<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\ProductContent;
use App\Models\ProjectTypesToWay;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductWay
 *
 * @property int $id
 * @property string|null $name
 *
 * @property Collection|ProjectTypesToWay[] $project_types_to_ways
 * @property Collection|ProductContent[] $product_contents
 *
 * @package App\Models\Base
 */
class ProductWay extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'product_way';
	public $timestamps = false;

	public function project_types_to_ways()
	{
		return $this->hasMany(ProjectTypesToWay::class, 'way_id');
	}

	public function product_contents()
	{
		return $this->hasMany(ProductContent::class, 'way_id');
	}
}
