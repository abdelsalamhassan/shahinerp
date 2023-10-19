<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleAccessoryTypesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'accessory_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_accessory_types')->ignore($this->id),
            ],

            'accessory_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_accessory_types')->ignore($this->id),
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