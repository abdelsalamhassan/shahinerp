<?php

namespace Modules\SCS\Entities;

use App\Models\Store3\ProductContent;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ScsSwpPacking extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'scs_swp_packings';

    protected $fillable = [
        'name',
        'code',
        'finance_code',
        'top_layer',
        'bottom_layer',
        'swp_type',
        'swp_thk',
        'notes',
        'added_by',
        'updated_by',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = DB::connection($this->connection)->getDatabaseName() . '.' . $this->getTable();
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function items()
    {
        return $this->hasMany(ScsSwpPackingItem::class, 'packing_id');
    }

    public function sandwichPanels()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(
            ProductContent::class,
            $database . '.scs_swp_packing_items',
            'packing_id',
            'product_content_id'
        )->withTimestamps()->withPivot(['quantity']);
    }

    public function addedBy()
    {
        return $this->belongsTo(\Modules\Management\Entities\User::class, 'added_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(\Modules\Management\Entities\User::class, 'updated_by');
    }

    public function topLayer()
    {
        return $this->belongsTo(\Modules\SCS\Entities\Material::class, 'top_layer');
    }

    public function bottomLayer()
    {
        return $this->belongsTo(\Modules\SCS\Entities\Material::class, 'bottom_layer');
    }

    public function swpType()
    {
        return $this->belongsTo(\Modules\SCS\Entities\Material::class, 'swp_type');
    }

    public function swpThk()
    {
        return $this->belongsTo(\Modules\SCS\Entities\Material::class, 'swp_thk');
    }
}
