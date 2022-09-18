<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StoreNote
 *
 * @property int $id
 * @property string|null $title
 * @property Carbon $created
 * @property string $created_by
 * @property string|null $dismissed_by
 * @property Carbon|null $dismissed
 * @property string $body
 * @property bool $active
 *
 * @package App\Models\Base
 */
class StoreNote extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'store_notes';
	public $timestamps = false;

	protected $casts = [
		'active' => 'bool'
	];

	protected $dates = [
		'created',
		'dismissed'
	];
}
