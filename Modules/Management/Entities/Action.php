<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class action extends Model
{
    use SoftDeletes;
    protected $fillable = ['action_name'];


    public function sections(){
        return $this->belongsToMany(Section::class,'action_group_section')->withPivot('group_id')->withTimestamps();
    }

    public function groups(){
        return $this->belongsToMany(Action::class,'action_group_section')->withPivot('section_id')->withTimestamps();
    }
}
