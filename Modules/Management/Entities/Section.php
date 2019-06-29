<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class section extends Model
{
    use SoftDeletes;
    protected $fillable = ['section_name','page_id'];

    public function page(){
        return $this->belongsTo(Page::class);
    }

    public function groups(){
        return $this->belongsToMany(Group::class,'action_group_section')->withPivot('action_id')->withTimestamps();
    }

    public function actions(){
        return $this->belongsToMany(Action::class,'action_group_section')->withPivot('group_id')->withTimestamps();
    }
}
