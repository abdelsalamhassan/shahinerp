<?php

namespace Modules\SCS\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class ScsJob extends Model
{
    use HasFactory,softDeletes;

    protected $fillable = [
        'job_number', 'inquiry_number', 'client_name', 'project_name', 'building_type',
        'building_length', 'building_width', 'has_crane', 'has_mezzanine', 'revision_number',
        'total_cost', 'is_closed', 'closed_at', 'added_by', 'updated_by', 'closed_by',
    ];

    protected $dates = ['closed_at', 'deleted_at'];
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    protected static function newFactory()
    {
        return \Modules\SCS\Database\factories\ScsJobFactory::new();
    }
    public function addedBy(){
        return $this->belongsTo(User::class,'added_by');
    }
    public function updatedBy(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
