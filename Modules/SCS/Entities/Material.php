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

    protected $guarded = [];
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


    public function jobs()
    {
        return $this->belongsToMany(ScsJob::class, 'job_materials', 'material_id', 'job_id')
            ->withPivot('quantity', 'total_weight', 'total_cost', 'added_by')
            ->withTimestamps();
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

