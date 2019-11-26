<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class KitchenIssueOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [];

    protected $appends = [
        'price' => 0
    ];


    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
    public function issues()
    {
        return $this->hasMany(KitchenIssue::class,'issue_order_id');
    }

    public function getPriceAttribute()
    {
        return intval($this->issues()
            ->sum('total_price')
        );
    }

}
