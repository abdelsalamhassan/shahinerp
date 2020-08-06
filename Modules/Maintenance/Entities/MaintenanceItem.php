<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\PurchaseRequestItem;

class MaintenanceItem extends Model
{
    protected $guarded = [];
    protected $appends = [
        'secondary_quantity',
        'price',
        'total_issue_price',
        'total_entry_price',
//        'plumper',
    ];

    public function shelves()
    {
        return $this->belongsTo(MaintenanceShelve::class, 'maintenance_shelve_id'); //item can be in many shelve
    }

    public function storages()
    {
        return $this->belongsTo(MaintenanceStorage::class, 'maintenance_storage_id');
    }

    public function machines()
    {
        return $this->belongsTo(MaintenanceMachine::class, 'maintenance_machine_id'); //item belongs to many machine
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function types()
    {
        return $this->belongsTo(MaintenanceType::class, 'maintenance_type_id'); //item can be in many type
    }

    public function units()
    {
        return $this->belongsTo(MaintenanceUnit::class, 'maintenance_unit_id'); //item has many unit
    }

    public function itemPrimaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class, 'item_primary_unit_id');
    }

    public function itemSecondaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class, 'item_secondary_unit_id');
    }

    public function entries()
    {
        return $this->hasMany(MaintenanceEntry::class, 'item_id')->whereHas('MaintenanceInvoice', function ($query) {
            $query->where('is_accounting_approved', 1)->where('is_finance_approved', 1);
        });
    }

    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class, 'item_id')->whereHas('issueOrder', function ($query) {
            $query->where('is_saved', 1);
        });
    }
    

    public function getSecondaryQuantityAttribute()
    {
        return doubleval($this->entries()->sum('available_secondary_quantity'));
    }

    public function getPriceAttribute()
    {
        return $this->entries()
                ->selectRaw('SUM(available_secondary_quantity * secondary_unit_price) as available_price')
                ->first()->available_price;
    }

    public function getTotalIssuePriceAttribute()
    {
        return doubleval($this->issues()->sum('total_price'));
    }

    public function getTotalEntryPriceAttribute()
    {
        return doubleval($this->entries()->sum('total_price'));
    }
    public function purchaseRequestItem()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

//    public function getPlumperAttribute()
//    {
//        return 'Pl';
//    }
}
