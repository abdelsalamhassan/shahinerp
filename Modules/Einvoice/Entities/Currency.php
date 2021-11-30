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
 * Class Currency
 * 
 * @property int $id
 * @property string $code_ar
 * @property string $code_en
 * @property string $name_ar
 * @property string $name_en
 * @property bool $is_default
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 * @property Collection|InvoiceItem[] $invoice_items
 * @property Collection|Invoice[] $invoices
 * @property Collection|NoticeItem[] $notice_items
 * @property Collection|Notice[] $notices
 *
 * @package App\Models
 */
class Currency extends Model
{
	use SoftDeletes;
	protected $table = 'currencies';

	protected $casts = [
		'is_default' => 'bool',
		'created_by' => 'int',
		'updated_by' => 'int'
	];

	protected $fillable = [
		'code_ar',
		'code_en',
		'name_ar',
		'name_en',
		'is_default',
		'created_by',
		'updated_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function invoice_items()
	{
		return $this->hasMany(InvoiceItem::class, 'vat_currency_id');
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class, 'vat_currency_id');
	}

	public function notice_items()
	{
		return $this->hasMany(NoticeItem::class, 'vat_currency_id');
	}

	public function notices()
	{
		return $this->hasMany(Notice::class, 'vat_currency_id');
	}
}
