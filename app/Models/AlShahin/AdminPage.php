<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\Report;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminPage
 *
 * @property int $id
 * @property int $module_id
 * @property string $name
 * @property string $name_ar
 *
 * @property Collection|Report[] $reports
 *
 * @package App\Models\Base
 */
class AdminPage extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_pages';
	public $timestamps = false;

	protected $casts = [
		'module_id' => 'int'
	];

	public function reports()
	{
		return $this->hasMany(Report::class, 'page_id');
	}
}
