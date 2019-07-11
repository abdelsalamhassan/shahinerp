<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehiclesDataFile extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'original_file_name',
        'vehicles_data_file_type',
        'vehicles_data_file',
        'vehicles_data_notes',
        'is_processed',
        'added_by'
    ];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
