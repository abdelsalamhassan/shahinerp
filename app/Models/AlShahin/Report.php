<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\AdminModule;
use App\Models\AdminPage;
use App\Models\AdminUnit;
use App\Models\ReportsUsage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Report
 *
 * @property int $id
 * @property string $name_ar
 * @property int $unit_id
 * @property int $module_id
 * @property int $page_id
 *
 * @property AdminUnit $admin_unit
 * @property AdminModule $admin_module
 * @property AdminPage $admin_page
 * @property Collection|ReportsUsage[] $reports_usages
 *
 * @package App\Models\Base
 */
class Report extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'reports';
	public $timestamps = false;

	protected $casts = [
		'unit_id' => 'int',
		'module_id' => 'int',
		'page_id' => 'int'
	];

	public function admin_unit()
	{
		return $this->belongsTo(AdminUnit::class, 'unit_id');
	}

	public function admin_module()
	{
		return $this->belongsTo(AdminModule::class, 'module_id');
	}

	public function admin_page()
	{
		return $this->belongsTo(AdminPage::class, 'page_id');
	}

	public function reports_usages()
	{
		return $this->hasMany(ReportsUsage::class);
	}
}
