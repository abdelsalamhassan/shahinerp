<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\AdminUser;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReportsUsage
 *
 * @property int $id
 * @property int $report_id
 * @property int $user_id
 * @property Carbon $created
 *
 * @property AdminUser $admin_user
 * @property Report $report
 *
 * @package App\Models\Base
 */
class ReportsUsage extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'reports_usage';
	public $timestamps = false;

	protected $casts = [
		'report_id' => 'int',
		'user_id' => 'int'
	];

	protected $dates = [
		'created'
	];

	public function admin_user()
	{
		return $this->belongsTo(AdminUser::class, 'user_id');
	}

	public function report()
	{
		return $this->belongsTo(Report::class);
	}
}
