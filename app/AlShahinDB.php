<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class AlShahinDB extends Model
{
    use HasFactory;
    use ReadOnlyTrait;
    protected $connection = 'mysql4';
    protected $table      = 'product_projects';
    public $timestamps    = false;

}
