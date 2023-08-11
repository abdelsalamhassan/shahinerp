<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupplierRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            
                'supplier_name_ar' => [
                    'required',
                    'max:190',
                    Rule::unique('store_suppliers')->ignore($this->id),
                ],
    
                'supplier_name_en' => [
                    'required',
                    'max:190',
                    Rule::unique('store_suppliers')->ignore($this->id),
                ],
                
                'supplier_address' => [
                    'nullable',
                    'string',
                    'max:190',
                ],
                
                'supplier_phone' => [
                    'nullable',
                    'string',
                    'max:190',
                ],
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