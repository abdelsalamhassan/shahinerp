<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class InventoryProject extends Model
{
    use ReadOnlyTrait;

    protected $connection = 'inventory';
    protected $table = 'product_projects';
    public $timestamps = false;
    protected $fillable = [
        'project_number'
    ];
    protected $hidden = [
        'project_type',
        'project_id',
        'path',
        'is_free',
        'is_trustiship',
        'is_active',
        'project_date',
        'close_date',
        'attachment',
        'project_sales_man',
        'store_a',
        'store_b',
        'created_at'

    ];
}
