<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ToolsStatus
 *
 * @property int $id
 * @property string $status
 *
 * @package App\Models\Base
 */
class ToolsStatus extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'tools_status';
	public $timestamps = false;
}
