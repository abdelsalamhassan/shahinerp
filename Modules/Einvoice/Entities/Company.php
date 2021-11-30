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
 * Class Company
 * 
 * @property int $id
 * @property string $code
 * @property string $name_ar
 * @property string $name_en
 * @property string $cr_number
 * @property string $vat_no
 * @property string|null $phone_number
 * @property string|null $fax_number
 * @property string $email
 * @property string $website
 * @property string|null $logo
 * @property string|null $full_logo
 * @property string|null $invoice_template
 * @property int $invoice_serial_start
 * @property int|null $invoice_user
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 * @property Collection|CustomerType[] $customer_types
 * @property Collection|Invoice[] $invoices
 * @property Collection|Salesman[] $salesmen
 * @property Collection|Service[] $services
 *
 * @package App\Models
 */
class Company extends Model
{
	use SoftDeletes;
	protected $table = 'companies';

	protected $casts = [
		'invoice_serial_start' => 'int',
		'invoice_user' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int'
	];

	protected $fillable = [
		'code',
		'name_ar',
		'name_en',
		'cr_number',
		'vat_no',
		'phone_number',
		'fax_number',
		'email',
		'website',
		'logo',
		'full_logo',
		'invoice_template',
		'invoice_serial_start',
		'invoice_user',
		'created_by',
		'updated_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function customer_types()
	{
		return $this->hasMany(CustomerType::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	public function salesmen()
	{
		return $this->hasMany(Salesman::class);
	}

	public function services()
	{
		return $this->hasMany(Service::class);
	}
}
