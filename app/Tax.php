<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $fillable =['ar_name' , 'en_name','tax_type','tax'];

}
