<?php

namespace Modules\SCS\Observers;

use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\ScsJob;

class MaterialObserver
{
    // Modules/SCS/Observers/MaterialObserver.php
    public function updated(Material $material)
    {
        if ($material->isDirty('unit_book_price')) {
            $jobs = ScsJob::whereHas('materials', function ($query) use ($material) {
                $query->where('material_id', $material->id);
            })/*->where('is_closed', false)*/->get();

            foreach ($jobs as $job) {
                $pivot = $job->materials()->where('material_id', $material->id)->first()->pivot;
                $quantity = $pivot->quantity;
                $newTotalCost = $quantity * $material->unit_book_price;

                $job->materials()->updateExistingPivot($material->id, [
                    'unit_book_price' => $material->unit_book_price,
                    'total_cost' => $newTotalCost,
                ]);
            }
        }
    }
}
