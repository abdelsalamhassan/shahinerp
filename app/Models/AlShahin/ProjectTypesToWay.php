<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\ProductProjectsType;
use App\Models\ProductWay;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProjectTypesToWay
 *
 * @property int $id
 * @property int $type_id
 * @property int $way_id
 *
 * @property ProductProjectsType $product_projects_type
 * @property ProductWay $product_way
 *
 * @package App\Models\Base
 */
class ProjectTypesToWay extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'project_types_to_way';
	public $timestamps = false;

	protected $casts = [
		'type_id' => 'int',
		'way_id' => 'int'
	];

	public function product_projects_type()
	{
		return $this->belongsTo(ProductProjectsType::class, 'type_id');
	}

	public function product_way()
	{
		return $this->belongsTo(ProductWay::class, 'way_id');
	}
}
