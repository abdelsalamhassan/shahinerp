<?php

namespace Modules\Strumis\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class SalesQuotationReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sales_quotation_reports';
    protected $fillable = [
        'EnquiryID',
        'CustomerID',
        'revision',
        'estimation_date',
        'estimation_cost',
        'quotation_date',
        'quotation_cost',
        'status',
        'added_by'
    ];

    protected $casts = [
        'estimation_date' => 'date',
        'quotation_date' => 'date',
        'estimation_cost' => 'decimal:2',
        'quotation_cost' => 'decimal:2',
    ];

    public function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'EnquiryID', 'EnquiryID');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'CustomerID', 'CustomerID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by', 'id');
    }
}