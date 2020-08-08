<?php

namespace Modules\Maintenance\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Maintenance\Entities\MaintenanceItem;

class StoreItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(MaintenanceItem $item,Request $request)
    {
//        dd($request->all());
        return [

                'item_name_ar'=>'required|string|unique:maintenance_items,item_name_ar',
                'item_name_en'=>'required|string|unique:maintenance_items,item_name_en',
                'item_description' =>'required|unique:maintenance_items,item_name_en',
                'item_image' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
                'maintenance_unit_id'=>'exists:maintenance_units,id',
                'item_primary_unit_id'=>'required|exists:maintenance_units,id',
                'item_secondary_unit_id'=>'required|exists:maintenance_units,id',
                'maintenance_machine_id'=>'required_if:itemType,M|nullable|exists:maintenance_machines,id',
            
 //                'plumper' =>'required_with:maintenance_machine_id',
//                'maintenance_shelve_id'=>'required|exists:maintenance_shelves,id',
//                'maintenance_storage_id' => 'required|exists:maintenance_storages,id',
                'maintenance_type_id' =>'required|exists:maintenance_types,id',

        ];


    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
