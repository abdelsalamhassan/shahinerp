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
 * Class Notice
 * 
 * @property int $id
 * @property int $invoice_id
 * @property Carbon $issue_date
 * @property int $serial_number
 * @property string|null $alpha_serial_number
 * @property float $total_amount
 * @property float $total_discount
 * @property float $total_amount_no_vat
 * @property int $amount_currency_id
 * @property float $vat_percentage
 * @property float $vat_amount
 * @property int $vat_currency_id
 * @property float $currency_rate
 * @property float $total_amount_with_vat
 * @property string|null $notes
 * @property int $created_by
 * @property int|null $saved_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $saved_at
 * 
 * @property Currency $currency
 * @property User|null $user
 * @property Invoice $invoice
 * @property Collection|NoticeItem[] $notice_items
 *
 * @package App\Models
 */
class Notice extends Model
{
	use SoftDeletes;
	protected $table = 'notices';

	protected $casts = [
		'invoice_id' => 'int',
		'serial_number' => 'int',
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
		'saved_at'
	];

	protected $fillable = [
		'invoice_id',
		'issue_date',
		'serial_number',
		'alpha_serial_number',
		'total_amount',
		'total_discount',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'notes',
		'created_by',
		'saved_by',
		'updated_by',
		'saved_at'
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

	public function notice_items()
	{
		return $this->hasMany(NoticeItem::class);
	}
}
