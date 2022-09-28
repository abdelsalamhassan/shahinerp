<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use App\Models\AlShahin\ProductProject;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Production\Entities\Delivery;

/**
 * Class NonMetalAllocation
 *
 * @property int $id
 * @property int $pro_id
 * @property int $in_id
 * @property int $count_of_pro
 * @property int $quantity
 * @property Carbon $created
 * @property int $project_number
 * @property bool $history
 * @property int $p_id
 *
 * @package App\Models\Base
 */
class NonMetalAllocation extends Model
{
    use ReadOnlyTrait;
	protected $connection = 'mysql3';
	protected $table = 'non_metal_allocation';
	public $timestamps = false;
    protected $guarded = [];
	protected $casts = [
		'pro_id' => 'int',
		'in_id' => 'int',
		'count_of_pro' => 'int',
		'quantity' => 'int',
		'project_number' => 'int',
		'history' => 'bool',
		'p_id' => 'int'
	];

	protected $dates = [
		'created'
	];
//    public function product(){
//        return $this->belongsTo(ProductsContent::class, 'pro_id');
//    }
//    public function deliveries()
//    {
//        return $this->belongsToMany(Delivery::class,'delivery_accessories')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
//    }
//    public function nonMetalOuts()
//    {
//        return $this->hasMany(NonMetalOut::class , 'blk_id');
//    }
}
