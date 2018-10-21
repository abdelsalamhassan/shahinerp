<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;

class section extends Model
{
    protected $fillable = ['section_name','page_id','added_by','updated_by','deleted_by'];
}
