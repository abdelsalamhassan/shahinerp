<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminRolesError
 *
 * @property int $id
 * @property string $pa
 * @property string $re
 * @property Carbon $created
 *
 * @package App\Models\Base
 */
class AdminRolesError extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_roles_errors';
	public $timestamps = false;

	protected $dates = [
		'created'
	];
}
