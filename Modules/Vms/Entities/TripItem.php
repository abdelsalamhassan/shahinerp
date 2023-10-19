<?php

namespace Modules\Vms\Entities;

use App\InventoryProject;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Routes;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class TripItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'trip_id',
        'cargo_cost',
        'cargo_weight',
        'project_id'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class, 'trip_id');
    }

    public function project(){
        return $this->belongsTo(InventoryProject::class,'project_id');
    }
}
