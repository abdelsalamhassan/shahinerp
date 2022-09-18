<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Project
 *
 * @property int $id
 * @property string $project_name
 *
 * @package App\Models\Base
 */
class Project extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'projects';
	public $timestamps = false;
}
