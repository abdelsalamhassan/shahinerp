<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TzWhoIsOnline
 *
 * @property int $id
 * @property int $user_id
 * @property Carbon $login_date
 * @property Carbon $last_activity
 * @property string $ip_address
 *
 * @package App\Models\Base
 */
class TzWhoIsOnline extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'tz_who_is_online';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int'
	];

	protected $dates = [
		'login_date',
		'last_activity'
	];
}
