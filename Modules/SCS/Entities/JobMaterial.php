<?php

namespace Modules\SCS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobMaterial extends Model
{

    protected $fillable = [];

    public static function boot()
    {
        parent::boot();
        static::saving(function ($jobMaterial) {
            $jobMaterial->total_weight = $jobMaterial->quantity * $jobMaterial->material->unit_weight;
            $jobMaterial->total_cost = $jobMaterial->quantity * $jobMaterial->unit_book_price;
        });
    }

}
