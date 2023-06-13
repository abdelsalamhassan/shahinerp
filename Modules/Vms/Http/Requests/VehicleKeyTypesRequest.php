<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleKeyTypesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
                'key_type_ar' => [
                    'required',
                    'max:190',
                    Rule::unique('vehicle_key_types')->ignore($this->id),
                ],
    
                'key_type_en' => [
                    'required',
                    'max:190',
                    Rule::unique('vehicle_key_types')->ignore($this->id),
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