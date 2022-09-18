<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminGroup
 *
 * @property int $id
 * @property string|null $title_en
 * @property string|null $title_ar
 * @property int $store_id
 *
 * @package App\Models\Base
 */
class AdminGroup extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_groups';
	public $timestamps = false;

	protected $casts = [
		'store_id' => 'int'
	];
}
