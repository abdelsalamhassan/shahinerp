<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class InvoiceItem extends Model
{
	use SoftDeletes;
	protected $table = 'invoice_items';

	protected $fillable = [
		'invoice_id',
		'service_id',
		'service_description',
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

	public function amountCurrency()
	{
		return $this->belongsTo(Currency::class, 'amount_currency_id');
	}

	public function vatCurrency()
	{
		return $this->belongsTo(Currency::class, 'vat_currency_id');
	}


    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function invoice()
	{
		return $this->belongsTo(Invoice::class);
	}

    public function billable()
    {
        return $this->morphTo();
    }
//	public function service()
//	{
//		return $this->belongsTo(Service::class);
//	}

}
