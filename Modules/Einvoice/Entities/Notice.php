<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Einvoice\Entities\Currency;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
	use SoftDeletes;
	protected $table = 'notices';

	protected $dates = [
		'issue_date',
		'saved_at'
	];

	protected $fillable = [
		'unique_id',
		'serial_number',
        'invoice_id',
        'notice_type_id',
        'is_credit',
		'issue_date',
		'issue_reason',
		'supply_date',
		'is_simplified',
		'alpha_serial_number',
		'total_amount',
		'total_discount',
		'discount_percentage',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'tax_code',
		'amount_in_words',
		'notes',
		'qr_data',
		'pdf_path',
		'xml_path',
		'e_invoice_path',
		'hash',
		'payment_type_id',
		'payment_term_id',
		'company_bank_account_id',
		'special_transaction_desc',
		'crypto_stamp',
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

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class,'updated_by');
    }

	public function invoice()
	{
		return $this->belongsTo(Invoice::class);
	}

	public function noticeItems()
	{
		return $this->hasMany(NoticeItem::class);
	}

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class,'payment_type_id');
    }

    public function paymentTerm()
    {
        return $this->belongsTo(paymentTerm::class,'payment_term_id');
    }

    public function companyBankAccount()
    {
        return $this->belongsTo(BankAccount::class,'company_bank_account_id');
    }
}
