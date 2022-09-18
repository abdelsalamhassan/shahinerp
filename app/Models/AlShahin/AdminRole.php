<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminRole
 *
 * @property int $id
 * @property int|null $gId
 * @property int $unit_id
 * @property int $page_id
 * @property int $action_id
 * @property int $module_id
 * @property bool $authorized
 *
 * @package App\Models\Base
 */
class AdminRole extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_roles';
	public $timestamps = false;

	protected $casts = [
		'gId' => 'int',
		'unit_id' => 'int',
		'page_id' => 'int',
		'action_id' => 'int',
		'module_id' => 'int',
		'authorized' => 'bool'
	];
}
