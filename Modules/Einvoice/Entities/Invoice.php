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
 * Class Invoice
 * 
 * @property int $id
 * @property string $unique_id
 * @property int $serial_number
 * @property int $company_id
 * @property int $customer_id
 * @property int|null $salesman_id
 * @property string|null $alpha_serial_number
 * @property Carbon $issue_date
 * @property Carbon $supply_date
 * @property bool $is_simplified
 * @property float $total_amount
 * @property float $total_discount
 * @property float $total_amount_no_vat
 * @property int $amount_currency_id
 * @property float $vat_percentage
 * @property float $vat_amount
 * @property int $vat_currency_id
 * @property float $currency_rate
 * @property float $total_amount_with_vat
 * @property string $amount_in_wrods
 * @property string|null $notes
 * @property string $qr_code_path
 * @property string $xml_path
 * @property string $e_invoice_path
 * @property int $created_by
 * @property int|null $saved_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $saved_at
 * @property string|null $deleted_at
 * 
 * @property Currency $currency
 * @property Company $company
 * @property User|null $user
 * @property Customer $customer
 * @property Salesman|null $salesman
 * @property Collection|InvoiceItem[] $invoice_items
 * @property Collection|Notice[] $notices
 *
 * @package App\Models
 */
class Invoice extends Model
{
	use SoftDeletes;
	protected $table = 'invoices';

	protected $casts = [
		'serial_number' => 'int',
		'company_id' => 'int',
		'customer_id' => 'int',
		'salesman_id' => 'int',
		'is_simplified' => 'bool',
		'total_amount' => 'float',
		'total_discount' => 'float',
		'total_amount_no_vat' => 'float',
		'amount_currency_id' => 'int',
		'vat_percentage' => 'float',
		'vat_amount' => 'float',
		'vat_currency_id' => 'int',
		'currency_rate' => 'float',
		'total_amount_with_vat' => 'float',
		'created_by' => 'int',
		'saved_by' => 'int',
		'updated_by' => 'int'
	];

	protected $dates = [
		'issue_date',
		'supply_date',
		'saved_at'
	];

	protected $fillable = [
		'unique_id',
		'serial_number',
		'company_id',
		'customer_id',
		'salesman_id',
		'alpha_serial_number',
		'issue_date',
		'supply_date',
		'is_simplified',
		'total_amount',
		'total_discount',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'amount_in_wrods',
		'notes',
		'qr_code_path',
		'xml_path',
		'e_invoice_path',
		'created_by',
		'saved_by',
		'updated_by',
		'saved_at'
	];

	public function currency()
	{
		return $this->belongsTo(Currency::class, 'vat_currency_id');
	}

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	public function salesman()
	{
		return $this->belongsTo(Salesman::class);
	}

	public function invoice_items()
	{
		return $this->hasMany(InvoiceItem::class);
	}

	public function notices()
	{
		return $this->hasMany(Notice::class);
	}
}
