<?php

namespace Modules\Production\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class TechnicalUploadRequest extends Model
{
    use HasFactory , SoftDeletes;
    protected $guarded = [];
    protected $dates = ['closed_at'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function creator() {
        return $this->belongsTo(User::class,'created_by');
    }
    public function closer(){
        return $this->belongsTo(User::class,'closed_by');
    }

}
