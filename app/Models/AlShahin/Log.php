<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Log
 *
 * @property int $id
 * @property Carbon $log_datetime
 * @property bool $log_status
 * @property string $log_host
 * @property string $log_user_agent
 * @property int $log_user
 * @property string $log_page
 * @property string $log_from_page
 * @property string $log_action
 * @property string|null $log_desc
 *
 * @package App\Models\Base
 */
class Log extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'log';
	public $timestamps = false;

	protected $casts = [
		'log_status' => 'bool',
		'log_user' => 'int'
	];

	protected $dates = [
		'log_datetime'
	];
}
