<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Salesman
 * 
 * @property int $id
 * @property int $company_id
 * @property string $code
 * @property string $name_ar
 * @property string $name_en
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Company $company
 * @property User|null $user
 * @property Collection|Invoice[] $invoices
 *
 * @package App\Models
 */
class Salesman extends Model
{
	use SoftDeletes;
	protected $table = 'salesmen';

	protected $casts = [
		'company_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int'
	];

	protected $fillable = [
		'company_id',
		'code',
		'name_ar',
		'name_en',
		'created_by',
		'updated_by'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}
}
