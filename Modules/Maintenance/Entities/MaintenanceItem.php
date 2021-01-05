<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\PurchaseRequestItem;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceItem extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $appends = [
        'secondary_quantity',
        'price',
        'total_issue_price',
        'total_entry_price',
        // 'avillable_entries_quantity_by_date', //Secondary Unit
        'entries_quantity_by_date',           //Secondary Unit
        // 'price_by_date',
        'total_issue_price_by_date',  
        'issue_quantity_by_date',             //Secondary Unit
        'total_entry_price_by_date',
    ];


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

    public function itemPrimaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class, 'item_primary_unit_id');
    }

    public function itemSecondaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class, 'item_secondary_unit_id');
    }

    public function purchaseRequestItem()
    {
        return $this->hasMany(MaintenancePurchaseRequestItem::class,'item_id');
    }

    public function entries()
    {
        return $this->hasMany(MaintenanceEntry::class, 'item_id')->where('is_approved', 1)->latest();      
    }

    public function entrySupplier()
    {
        return $this->hasMany(MaintenanceEntry::class, 'item_id')->latest()/*->whereHas('MaintenanceInvoice', function ($query) {
            $query->distinct('supplier_id');
        })*/;   
    }

    
    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class, 'item_id')
        /*->whereHas('issueOrder', function ($query) {
            $query->where('is_saved', 1);
        })*/;
    }

    public function getSecondaryQuantityAttribute()
    {
        return doubleval($this->entries()->sum('available_secondary_quantity'));
    }

    public function getPriceAttribute()
    {
        return $this->entries()
                ->selectRaw('SUM(price_with_taxes/secondary_unit_quantity*available_secondary_quantity) as available_price')
                ->first()->available_price;
    }

    public function getTotalIssuePriceAttribute()
    {
        return doubleval($this->issues()->sum('total_price'));
    }

    public function getTotalEntryPriceAttribute()
    {
        return doubleval($this->entries()->sum('price_with_taxes'));
    }

    
    ////////////////////////Start Reports Date Collections/////////////////////////////


    ///////////// First Entries By Invoice Date ////////////
    public function entriesByDate()
    {
        if (request()->date) {
             return $this->entries()->whereHas('MaintenanceInvoice', function ($query) {
                $query->where('invoice_date', '<=', request()->date);
            });
        }
    }

    public function getTotalEntryPriceByDateAttribute()
    {
        if ($this->entriesByDate()) {
            return doubleval($this->entriesByDate()->sum('price_with_taxes'));
        }
    }

    // public function getPriceByDateAttribute()
    // {
    //     if ($this->entriesByDate()) {
    //         return doubleval($this->entriesByDate()->selectRaw('SUM(price_with_taxes/secondary_unit_quantity*available_secondary_quantity) as available_price')
    //         ->first()->available_price);
    //     }
    // }

    
    // public function getAvillableEntriesQuantityByDateAttribute()
    // {
    //     if($this->entriesByDate()){
    //         return doubleval($this->entriesByDate()->sum('available_secondary_quantity'));
    //     }
        
    // }

    public function getEntriesQuantityByDateAttribute()
    {
        if($this->entriesByDate()){
            return doubleval($this->entriesByDate()->sum('secondary_unit_quantity'));
        }
        
    }

    ///////////// End Entries By Invoice Date ////////////

    ///////////// Second Issues By Issue Order Date ////////////
    public function issuesByDate()
    {
        if(request()->date){
            return $this->issues()->whereHas('issueOrder', function ($query) {
                $query->where('date','<=',request()->date);
            });
        }
       
    }

    public function getIssueQuantityByDateAttribute()
    {
        if ($this->entriesByDate()) {
            return doubleval($this->issuesByDate()->sum('secondary_quantity'));
        }
    }   

    public function getTotalIssuePriceByDateAttribute()
    {
        if ($this->entriesByDate()) {
            return doubleval($this->issuesByDate()->sum('total_price'));
        }
    }   
    ///////////////////// End Issues By Issue Order Date ////////////////////////////
    ////////////////////////End Reports Date Collections/////////////////////////////
   
}
