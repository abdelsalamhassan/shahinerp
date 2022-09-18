<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\ReportsUsage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminUser
 *
 * @property int $id
 * @property int $gId
 * @property string|null $uname
 * @property string|null $upass
 * @property string|null $email
 * @property string|null $full_name
 * @property bool|null $active
 * @property string|null $added_by
 * @property Carbon|null $added_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 *
 * @property Collection|ReportsUsage[] $reports_usages
 *
 * @package App\Models\Base
 */
class AdminUser extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_users';
	public $timestamps = false;

	protected $casts = [
		'gId' => 'int',
		'active' => 'bool'
	];

	protected $dates = [
		'added_at'
	];

	public function reports_usages()
	{
		return $this->hasMany(ReportsUsage::class, 'user_id');
	}
}
