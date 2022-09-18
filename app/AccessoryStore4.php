<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Production\Entities\Delivery;

class AccessoryStore4 extends Model
{
    use HasFactory;
//    protected $table = ['metal_content' ,'metal_out', 'non_metal_content','non_metal_out'];


    use ReadOnlyTrait;
    protected $connection = 'mysql3';
    protected $table = 'products_content';
    protected $table1 = 'metal_allocation';
//    protected $table2 = 'metal_out';
//    protected $table3 = 'non_metal_allocation';
//    protected $table4 = 'non_metal_out';
    public $timestamps = false;

    public function deliveries()
    {
        return $this->belongsToMany(Delivery::class,'delivery_accessories')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }

}
