<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store3;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\readonly\ReadOnlyTrait;

/**
 * Class ProductContent
 *
 * @property int $id
 * @property int $specification_id1
 * @property int $specification_id2
 * @property int $thickness_id
 * @property int $upper_sheet_thickness_id2
 * @property int $width_id
 * @property int $length_id
 * @property int $upper_sheet_thickness_id1
 * @property int $board_type_id
 * @property int $board_kind_id
 * @property string|null $title_ar
 * @property string|null $created_by
 * @property Carbon|null $created
 * @property string|null $updated_by
 * @property float $weight
 * @property Carbon $last_update
 * @property int $minimum
 * @property int $maximum
 * @property int $reorder_point
 *
 * @property ProductSpecification $product_specification
 * @property ProductUpperSheet $product_upper_sheet
 * @property ProductThickness $product_thickness
 * @property ProductWidth $product_width
 * @property ProductLength $product_length
 * @property ProductBoardsKind $product_boards_kind
 * @property ProductBoardsType $product_boards_type
 * @property Collection|StoreContent[] $store_contents
 *
 * @package App\Models\Store3
 */
class ProductContent extends Model
{
    use ReadOnlyTrait;
	protected $table = 'product_content';
	public $timestamps = false;
    protected $connection = 'mysql4';
    protected $guarded = [];
    const CREATED_AT = 'create_date';

	protected $casts = [
		'specification_id1' => 'int',
		'specification_id2' => 'int',
		'thickness_id' => 'int',
		'upper_sheet_thickness_id2' => 'int',
		'width_id' => 'int',
		'length_id' => 'int',
		'upper_sheet_thickness_id1' => 'int',
		'board_type_id' => 'int',
		'board_kind_id' => 'int',
		'created' => 'datetime',
		'weight' => 'float',
		'last_update' => 'datetime',
		'minimum' => 'int',
		'maximum' => 'int',
		'reorder_point' => 'int'
	];
}
