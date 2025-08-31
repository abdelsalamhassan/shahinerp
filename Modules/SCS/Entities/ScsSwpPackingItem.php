<?php

namespace Modules\SCS\Entities;

use App\Models\Store3\ProductContent;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScsSwpPackingItem extends Model
{
    use HasFactory;

    protected $table = 'scs_swp_packing_items';

    protected $fillable = [
        'packing_id',
        'product_content_id',
        'product_title',
        'quantity',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function packing()
    {
        return $this->belongsTo(ScsSwpPacking::class, 'packing_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductContent::class, 'product_content_id');
    }
} 