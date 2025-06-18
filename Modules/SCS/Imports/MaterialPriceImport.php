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
        $material = Material::where('name', $row['name'])->first();

        if ($material) {
            $priceFields = [
                'unit_book_price' => $row['price'] ?? null,
                'raw_material_price' => $row['raw_material_price'] ?? null,
                'std_welding_price' => $row['std_welding_price'] ?? null,
                'std_mhr_price_for_mfg' => $row['std_mhr_price_for_mfg'] ?? null,
                'over_head' => $row['over_head'] ?? null,
                'machine_depreciation' => $row['machine_depreciation'] ?? null,
            ];

            $priceChanged = false;
            foreach ($priceFields as $field => $newValue) {
                if (!is_null($newValue) && $material->$field != $newValue) {
                    $priceChanged = true;
                    $material->$field = $newValue;
                }
            }

            if ($priceChanged) {
                MaterialPriceHistory::create([
                    'material_id' => $material->id,
                    'old_price' => $material->unit_book_price,
                    'new_price' => $row['price'] ?? $material->unit_book_price,
                    'updated_by' => Auth::id(),
                    'changed_at' => now(),
                    'update_method' => 'import',
                ]);

                $material->updated_by = Auth::id();
                $material->save();
            }

            return $material;
        }

        return null; // Skip if material not found
    }
}
