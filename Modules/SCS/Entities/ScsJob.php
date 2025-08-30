<?php

namespace Modules\SCS\Entities;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Strumis\Entities\Contract;

class ScsJob extends Model
{
    use SoftDeletes;
    protected $table = 'scs_jobs';
    protected $fillable = [
        /*'job_number', 'inquiry_number', 'client_name',*/ 'project_id', 'building_type',
        'building_length', 'building_width', 'revision_number', 'has_crane', 'has_mezzanine',
        'notes','total_cost', 'is_closed', 'added_by', 'updated_by'
    ];

    protected $casts = [
        'has_crane' => 'boolean',
        'has_mezzanine' => 'boolean',
        'is_closed' => 'boolean'
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class,'project_id','ContractID');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'job_materials', 'job_id', 'material_id')
            ->withPivot('quantity', 'total_weight', 'total_cost', 'added_by')
            ->withTimestamps();
    }

    public function packings()
    {
        return $this->belongsToMany(\Modules\SCS\Entities\ScsSwpPacking::class, 'job_packings', 'job_id', 'packing_id')
            ->withPivot('quantity', 'added_by')
            ->withTimestamps();
    }
//
//    // Calculate total cost dynamically
//    public function getTotalCostAttribute()
//    {
//        return $this->materials->sum(function ($material) {
//            return $material->pivot->quantity * $material->unit_book_price;
//        }) ?? 0;
//    }

    public function designFiles()
    {
        return $this->hasMany(JobDesignFile::class, 'job_id');
    }
}
