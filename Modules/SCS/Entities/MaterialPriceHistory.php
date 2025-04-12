<?php

namespace Modules\SCS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Management\Entities\User;

class MaterialPriceHistory extends Model
{
    protected $table = 'material_price_history';

    protected $fillable = [
        'material_id',
        'old_price',
        'new_price',
        'updated_by',
        'changed_at',
        'update_method',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function booted()
    {
        static::created(function ($history) {
            $material = $history->material;
            $material->unit_book_price = $history->new_price;
            $material->save();
        });
    }
}
