<?php

namespace Modules\SCS\Observers;

use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\ScsJob;

class MaterialObserver
{
    public function updated(Material $material)
    {
        // Check if unit_book_price has changed
        if ($material->isDirty('unit_book_price')) {
            // Get all open jobs that use this material
            $jobs = ScsJob::whereHas('materials', function ($query) use ($material) {
                    $query->where('material_id', $material->id);
                })->get();

            foreach ($jobs as $job) {
                $pivot = $job->materials()->where('material_id', $material->id)->first()->pivot;
                $quantity = $pivot->quantity;
                $newTotalCost = $quantity * $material->unit_book_price;

                // Update the job_materials record
                $job->materials()->updateExistingPivot($material->id, [
                    'unit_book_price' => $material->unit_book_price,
                    'total_cost' => $newTotalCost,
                ]);
            }
        }
    }
}
