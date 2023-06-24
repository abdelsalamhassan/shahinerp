<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store3;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use MichaelAChrisco\readonly\ReadOnlyTrait;

/**
 * Class BoardAllocation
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
 * @package App\Models\Store3
 */
class BoardAllocation extends Model
{
    use ReadOnlyTrait;
	protected $table = 'board_allocation';
	public $timestamps = false;
    protected $connection = 'mysql4';
    protected $guarded = [];
    const CREATED_AT = 'create_date';

	protected $casts = [
		'pro_id' => 'int',
		'in_id' => 'int',
		'count_of_pro' => 'int',
		'quantity' => 'int',
		'created' => 'datetime',
		'project_number' => 'int',
		'history' => 'bool',
		'p_id' => 'int'
	];

    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    public function product(){
        return $this->belongsTo(ProductContent::class, 'pro_id');
    }

}
