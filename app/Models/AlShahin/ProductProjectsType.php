<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\ProjectTypesToWay;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductProjectsType
 *
 * @property int $id
 * @property string $name_ar
 * @property string $name_en
 *
 * @property Collection|ProjectTypesToWay[] $project_types_to_ways
 *
 * @package App\Models\Base
 */
class ProductProjectsType extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'product_projects_types';
	public $timestamps = false;

	public function project_types_to_ways()
	{
		return $this->hasMany(ProjectTypesToWay::class, 'type_id');
	}
}
