<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class MaintenanceEntry extends Model
{
    use SoftDeletes;

    protected $appends = [
        'invoice_date',
        'code_item'
    ];

    protected $fillable = [
        'item_id',
        'request_id',
        'invoice_id',
        'primary_unit_quantity',
        'unit_quantity_coefficient',
        'secondary_unit_quantity',
        'primary_unit_price',
        'secondary_unit_price',
        'total_price',
        'expiry_date',
        'entry_notes',
        'is_opening_balance',
        'is_approved',
        'added_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function item()
    {
        return $this->belongsTo(MaintenanceItem::class, 'item_id');
    }

    public function PurchaseRequest()
    {
        return $this->belongsTo(MaintenancePurchaceRequest::class, 'request_id');
    }

    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class, 'invoice_id');
    }

    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class,'entry_id');
    }

    public function allocations()
    {
        return $this->hasMany(MaintenanceAllocation::class,'entry_id');
    }

    public function getInvoiceDateAttribute()
    {
        return date($this->MaintenanceInvoice()->first()->invoice_date);
    }

    //  public function getCodeItemAttribute()
    //  {

    //      return strval($this->item()->first()->item_description)
    //          .' '
    //          . date('Y').date('m')
    //          .str_pad(1 + MaintenanceEntry::withTrashed()
    //                  ->where('created_at', 'like', date('Y-m').'-%')->count()
    //              , 4, '0', STR_PAD_LEFT);
    //  }
}
