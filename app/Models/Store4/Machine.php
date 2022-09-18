<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Machine
 *
 * @property int $id
 * @property string $name
 *
 * @package App\Models\Base
 */
class Machine extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'machines';
	public $timestamps = false;
}
