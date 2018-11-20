<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class section extends Model
{
    protected $fillable = ['section_name','page_id'];

    public function page(){
        return $this->belongsTo(Page::class);
    }
}
