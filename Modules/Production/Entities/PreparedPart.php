<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class PreparedPart extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function profileSize()
    {
        return $this->belongsTo(ProfileSize::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function length()
    {
        return $this->belongsTo(Length::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
