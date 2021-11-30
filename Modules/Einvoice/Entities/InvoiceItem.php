<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class InvoiceItem
 * 
 * @property int $id
 * @property int $invoice_id
 * @property int $service_id
 * @property float $quantity
 * @property float $unit_price
 * @property float $total_amount
 * @property float $total_discount
 * @property float $total_amount_no_vat
 * @property int $amount_currency_id
 * @property float $vat_percentage
 * @property float $vat_amount
 * @property int $vat_currency_id
 * @property float $currency_rate
 * @property float $total_amount_with_vat
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Currency $currency
 * @property User|null $user
 * @property Invoice $invoice
 * @property Service $service
 *
 * @package App\Models
 */
class InvoiceItem extends Model
{
	use SoftDeletes;
	protected $table = 'invoice_items';

	protected $casts = [
		'invoice_id' => 'int',
		'service_id' => 'int',
		'quantity' => 'float',
		'unit_price' => 'float',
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
		'updated_by' => 'int'
	];

	protected $fillable = [
		'invoice_id',
		'service_id',
		'quantity',
		'unit_price',
		'total_amount',
		'total_discount',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'created_by',
		'updated_by'
	];

	public function currency()
	{
		return $this->belongsTo(Currency::class, 'vat_currency_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function invoice()
	{
		return $this->belongsTo(Invoice::class);
	}

	public function service()
	{
		return $this->belongsTo(Service::class);
	}
}
