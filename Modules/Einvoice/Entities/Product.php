<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'company_id',
        'code',
        'name_ar',
        'name_en',
        'created_by',
        'updated_by'
    ];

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

    public function invoiceItems()
    {
        return $this->morphMany(InvoiceItem::class,'billable');
    }

    public function noticeItems()
    {
        return $this->morphMany(NoticeItem::class,'billable');
    }
}
