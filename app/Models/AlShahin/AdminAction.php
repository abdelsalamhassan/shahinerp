<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\AlShahin;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminAction
 *
 * @property int $id
 * @property string $name
 * @property string $name_ar
 *
 * @package App\Models\Base
 */
class AdminAction extends Model
{
	protected $connection = 'mysql4';
	protected $table = 'admin_actions';
	public $timestamps = false;
}
