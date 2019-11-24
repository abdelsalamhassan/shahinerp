<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class KitchenIssueOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

}
