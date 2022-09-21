<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\Store4\MetalAllocation;
use App\Models\Store4\NonMetalAllocation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductProject
 *
 * @property int $id
 * @property int $project_type
 * @property string|null $city
 * @property string $project_number
 * @property int $project_id
 * @property string $path
 * @property bool $is_free
 * @property bool $is_trustiship
 * @property bool $is_active
 * @property Carbon $project_date
 * @property Carbon|null $close_date
 * @property string|null $attachment
 * @property string|null $project_sales_man
 * @property int $store_a
 * @property int $store_b
 *
 * @package App\Models\Base
 */
class ProductProject extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'product_projects';
	public $timestamps = false;
    protected $guarded = [];
	protected $casts = [
		'project_type' => 'int',
		'project_id' => 'int',
		'is_free' => 'bool',
		'is_trustiship' => 'bool',
		'is_active' => 'bool',
		'store_a' => 'int',
		'store_b' => 'int'
	];

	protected $dates = [
		'project_date',
		'close_date'
	];
    public function metals(){
        return $this->hasMany(MetalAllocation::class,'pro_id');
    }
    public function nonMetals(){
        return $this->hasMany(NonMetalAllocation::class,'pro_id');
    }
}
