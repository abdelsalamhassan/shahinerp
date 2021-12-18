<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Invoice extends Model
{
	use SoftDeletes;
	protected $table = 'invoices';

	protected $fillable = [
		'unique_id',
		'serial_number',
		'company_id',
		'customer_id',
		'salesman_id',
		'salesman2_id',
		'alpha_serial_number',
        'po_number',
        'fabrication_number',
		'issue_date',
		'supply_date',
		'is_simplified',
		'total_amount',
		'total_discount',
		'total_amount_no_vat',
		'amount_currency_id',
//		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'amount_in_words',
		'notes',
		'qr_code_path',
		'xml_path',
		'e_invoice_path',
		'created_by',
		'saved_by',
		'updated_by',
		'saved_at'
	];


    public function amountCurrency()
    {
        return $this->belongsTo(Currency::class, 'amount_currency_id');
    }

    public function vatCurrency()
    {
        return $this->belongsTo(Currency::class, 'vat_currency_id');
    }

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	public function salesman()
	{
		return $this->belongsTo(Salesman::class);
	}

	public function salesman2()
	{
		return $this->belongsTo(Salesman::class,'salesman2_id');
	}

//	public function invoiceItems()
//	{
//		return $this->hasMany(InvoiceItem::class);
//	}

    public function services()
    {
        return $this->morphedByMany(Service::class,'billable','invoice_items');
    }

    public function products()
    {
        return $this->morphedByMany(Product::class,'billable','invoice_items');
    }

	public function notices()
	{
		return $this->hasMany(Notice::class);
	}

}
