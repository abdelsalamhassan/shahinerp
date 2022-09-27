<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

/**
 * Class ProductsContent
 *
 * @property int $id
 * @property int $type_id
 * @property int $cat_id
 * @property int|null $box_id
 * @property int|null $shelf_id
 * @property int $specification_id
 * @property string|null $name_ar
 * @property string|null $name_en
 * @property string|null $pro_size
 * @property string|null $pro_grade
 * @property string|null $alpha_code
 * @property string|null $description
 * @property float|null $weight
 * @property int|null $minimum
 * @property int|null $maximum
 * @property int|null $reorder_point
 * @property int|null $age
 * @property int|null $default_age
 * @property int|null $exipre
 * @property int|null $worn_point
 * @property int|null $storage_area
 * @property string $created_by
 * @property Carbon $created
 *
 * @package App\Models\Base
 */
class ProductsContent extends Model
{
    use ReadOnlyTrait;
	protected $connection = 'mysql3';
	protected $table = 'products_content';
    protected $guarded = [];
	public $timestamps = false;

	protected $casts = [
		'type_id' => 'int',
		'cat_id' => 'int',
		'box_id' => 'int',
		'shelf_id' => 'int',
		'specification_id' => 'int',
		'weight' => 'float',
		'minimum' => 'int',
		'maximum' => 'int',
		'reorder_point' => 'int',
		'age' => 'int',
		'default_age' => 'int',
		'exipre' => 'int',
		'worn_point' => 'int',
		'storage_area' => 'int'
	];

	protected $dates = [
		'created'
	];

    public function metals(){
        return $this->hasMany(MetalOut::class,'pro_id');
    }
    public function nonMetals(){
        return $this->hasMany(NonMetalOut::class,'pro_id');
    }
    public function metalContent(){
        return $this->hasMany(MetalContent::class,'pro_id');
    }
    public function nonMetalContent(){
        return $this->hasMany(NonMetalContent::class,'pro_id');
    }
}
