<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\Report;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminModule
 *
 * @property int $id
 * @property int $unit_id
 * @property string $name
 * @property string $name_ar
 *
 * @property Collection|Report[] $reports
 *
 * @package App\Models\Base
 */
class AdminModule extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_modules';
	public $timestamps = false;

	protected $casts = [
		'unit_id' => 'int'
	];

	public function reports()
	{
		return $this->hasMany(Report::class, 'module_id');
	}
}
