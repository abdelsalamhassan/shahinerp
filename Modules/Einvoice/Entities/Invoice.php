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
		'company_address_id',
		'company_identifier_id',
		'customer_id',
		'customer_address_id',
		'customer_identifier_id',
		'invoice_type_id',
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
		'saved_at',
        'is_signed'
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

	public function invoiceItems()
	{
		return $this->hasMany(InvoiceItem::class);
	}

	public function notices()
	{
		return $this->hasMany(Notice::class);
	}

    public function customerAddress()
    {
        return $this->belongsTo(Address::class,'customer_address_id');
    }

    public function companyAddress()
    {
        return $this->belongsTo(Address::class,'company_address_id');
    }

    public function invoiceType()
    {
        return $this->belongsTo(InvoiceType::class,'invoice_type_id');
    }

    public function issueTypes(){
        return $this->belongsToMany(IssueType::class,'invoice_issue_types','invoice_id','issue_type_id');
    }

    public function transactionTypes(){
        return $this->belongsToMany(TransactionType::class,'invoice_transaction_types','invoice_id','transaction_type_id');
    }

    public function paymentTypes()
    {
        return $this->belongsToMany(PaymentType::class,'invoice_payment_types','invoice_id','payment_type_id');
    }

    public function paymentTerm()
    {
        return $this->belongsTo(paymentTerm::class,'payment_term_id');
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
