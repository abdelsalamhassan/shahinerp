<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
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
        'is_active',
        'is_trustiship',
        'project_date',
        'close_date',
        'attachment',
        'project_sales_man',
        'store_a',
        'store_b',
        'created_at'

    ];

    public function __construct()
    {
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }
}
