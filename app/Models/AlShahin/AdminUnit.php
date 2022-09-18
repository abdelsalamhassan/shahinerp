<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use App\Models\Report;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminUnit
 *
 * @property int $id
 * @property string $name
 *
 * @property Collection|Report[] $reports
 *
 * @package App\Models\Base
 */
class AdminUnit extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_units';
	public $timestamps = false;

	public function reports()
	{
		return $this->hasMany(Report::class, 'unit_id');
	}
}
