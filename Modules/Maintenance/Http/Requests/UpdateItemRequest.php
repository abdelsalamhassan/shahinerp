<?php

namespace Modules\Maintenance\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Maintenance\Entities\MaintenanceItem;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
//        dd($this->item->id);
        return [
            'item_name_ar'=>'required|string|unique:maintenance_items,item_name_ar,'.$this->item->id,
            'item_name_en'=>'required|string|unique:maintenance_items,item_name_en,'.$this->item->id,
            'item_description' =>'required|unique:maintenance_items,item_description,'.$this->item->id,
            'item_image' => 'nullable|file|mimes:pdf,jpeg,jpg,png,bmp|max:2048',  
            'item_primary_unit_id'=>'required|exists:maintenance_units,id',
            'item_secondary_unit_id'=>'required|exists:maintenance_units,id',
            'maintenance_machine_id'=>'required_if:itemType,M|nullable|exists:maintenance_machines,id',
            'plumper'=>'nullable',
//            'maintenance_shelve_id'=>'required|exists:maintenance_shelves,id',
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
