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

	protected $fillable = [
		'unique_id',
		'serial_number',
        'invoice_id',
        'company_id',
        'company_address_id',
        'company_identifier_id',
        'customer_id',
        'customer_address_id',
        'customer_identifier_id',
        'notice_type_id',
        'credit_type_id',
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

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class,'updated_by');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

	public function invoice()
	{
		return $this->belongsTo(Invoice::class);
	}

	public function noticeItems()
	{
		return $this->hasMany(NoticeItem::class);
	}

    public function customerAddress()
    {
        return $this->belongsTo(Address::class,'customer_address_id');
    }

    public function companyAddress()
    {
        return $this->belongsTo(Address::class,'company_address_id');
    }

    public function issueTypes(){
        return $this->belongsToMany(IssueType::class,'notice_issue_types','notice_id','issue_type_id');
    }

    public function transactionTypes(){
        return $this->belongsToMany(TransactionType::class,'notice_transaction_types','notice_id','transaction_type_id');
    }

    public function paymentTypes()
    {
        return $this->belongsToMany(PaymentType::class,'notice_payment_types','notice_id','payment_type_id');
    }

    public function paymentTerm()
    {
        return $this->belongsTo(paymentTerm::class,'payment_term_id');
    }

    public function noticeType()
    {
        return $this->belongsTo(NoticeType::class,'notice_type_id');
    }


    public function creditType()
    {
        return $this->belongsTo(CreditType::class,'credit_type_id');
    }

    public function companyBankAccount()
    {
        return $this->belongsTo(BankAccount::class,'company_bank_account_id');
    }

    public function companyIdentifier()
    {
        return $this->belongsTo(Identifier::class,'company_identifier_id');
    }

    public function csutomerIdentifier()
    {
        return $this->belongsTo(Identifier::class,'customer_identifier_id');
    }

    public function mails(){
        return $this->morphMany('InvoiceMail','mailable');
    }
}
