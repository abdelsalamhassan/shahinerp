<?php

namespace Modules\SCS\Imports;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\MaterialPriceHistory;

class MaterialPriceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $material = Material::where('name', trim($row['name']))->first();

        if ($material && $material->unit_book_price != $row['price']) {
            // Log price change
            MaterialPriceHistory::create([
                'material_id' => $material->id,
                'old_price' => $material->unit_book_price,
                'new_price' => $row['price'],
                'updated_by' => Auth::id(),
                'changed_at' => now(),
                'update_method' => 'excel',
            ]);

            // Update the price
            $material->unit_book_price = $row['price'];
            $material->updated_by = Auth::id();
            $material->save();

            return $material;
        }

        return null; // Skip if no change or material not found
    }
}
