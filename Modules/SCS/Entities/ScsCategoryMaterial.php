<?php

namespace Modules\SCS\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class ScsCategoryMaterial extends Model
{
    use SoftDeletes;
    protected $table = 'scs_category_materials';

    protected $guarded = [];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    public function materials()
    {
        return $this->hasMany(Material::class, 'category_id');
    }
    public function addedBy(){
        return $this->belongsTo(User::class,'added_by');
    }
    public function updatedBy(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
