<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class  StoreItemCompIssue extends Model
{
    use SoftDeletes;
    protected $table= "store_itemComp_issues";
    protected $fillable = [
        'store_item_id',
        'issued_for_id',
        'issued_for_type',
        'quantity',
        'unit_price',
        'total_price',
        'issue_date',
        'issue_number',
        'issue_notes',
        'issue_attachment',
        'km_reading',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


    public function storeItem()
    {
        return $this->belongsTo(StoreItem::class,'store_item_id');
    }

    /*public function vehicle()
    {
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }*/

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function issueCompQuantities()
    {
//        return $this->belongsToMany(StoreItemQuantity::class,'item_issue_quantities','item_issue_id','quantity_id')->whereNull('item_issue_quantities.deleted_at')->withPivot('issue_quantity', 'issue_unit_price')->withTimestamps();
        return $this->belongsToMany(StoreItemCompQuantity::class,'itemComp_issue_quantities','item_issue_id','quantity_id')->withPivot('issue_quantity', 'issue_unit_price')->withTimestamps();
    }

//    public function issueCompReturns(){
//        return $this->hasMany(StoreItemCompReturn::class,'item_issue_id');
//    }

    public function issued_for()
    {
        return $this->morphTo(__FUNCTION__, 'issued_for_type', 'issued_for_id');
    }
}