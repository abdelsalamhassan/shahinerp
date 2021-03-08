<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Tax extends Model
{
    use SoftDeletes;
    protected $fillable =['ar_name' , 'en_name','tax_type','tax'];

}
