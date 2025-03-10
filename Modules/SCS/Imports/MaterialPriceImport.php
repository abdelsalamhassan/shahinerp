<?php

namespace Modules\SCS\Imports;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Modules\SCS\Entities\Material;

class MaterialPriceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $material = Material::where('name', $row['name'])->first();
        if ($material) {
            $material->unit_book_price = $row['price'];
            $material->updated_by = Auth::id();
            $material->save();
        }
        return $material;
    }
}
