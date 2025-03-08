<?php

namespace Modules\SCS\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Material extends Model
{
    protected $table = 'materials';

    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'specs',
        'unit',
        'unit_weight',
        'unit_book_price',
        'added_by',
        'updated_by',
    ];
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function category()
    {
        return $this->belongsTo(ScsCategoryMaterial::class, 'category_id');
    }


    public function addedBy(){
        return $this->belongsTo(User::class,'added_by');
    }
    public function updatedBy(){
        return $this->belongsTo(User::class,'updated_by');
    }
}

