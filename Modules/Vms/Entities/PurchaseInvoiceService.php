<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class PurchaseInvoiceService extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'invoice_id',
        'service_description',
        'unit_id',
        'quantity',
        'unit_price',
        'total_price',
        'service_notes',
        'added_by',
        'purchase_requester_id',
        'purchase_request_id',
        'vehicle_id',
        'unit_price_without_vat',
        'vat_percentage',
        'unit_price_vat_amount',
        'total_price_without_vat'
    ];

    public function invoice(){
        return $this->belongsTo(PurchaseInvoice::class,'invoice_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function unit(){
        return $this->belongsTo(StoreItemUnit::class,'unit_id');
    }

    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class,'purchase_request_id');
    }

    public function purchaseRequester(){
        return $this->belongsTo(StorePurchaseRequester::class,'purchase_requester_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }
}
