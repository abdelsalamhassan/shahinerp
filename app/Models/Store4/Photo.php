<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Photo
 *
 * @property int $id
 * @property int $pro_id
 * @property string $photo
 *
 * @package App\Models\Base
 */
class Photo extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'photos';
	public $timestamps = false;

	protected $casts = [
		'pro_id' => 'int'
	];
}
