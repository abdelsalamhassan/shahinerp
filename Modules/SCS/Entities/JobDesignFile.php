<?php

namespace Modules\SCS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Management\Entities\User;

class JobDesignFile extends Model
{
    protected $fillable = ['job_id', 'file_path', 'file_type','original_file_name','added_by'];

    public function job()
    {
        return $this->belongsTo(ScsJob::class, 'job_id');
    }
    public function addedBy(){
        return $this->belongsTo(User::class,'added_by');
    }

}
