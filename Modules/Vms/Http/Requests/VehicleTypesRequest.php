<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleTypesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_classification_id' => [
                'required',
                'integer',
                'exists:vehicle_classifications,id'
            ],

            'vehicle_type_ar'  =>[
                'required',
                'max:190',
                Rule::unique('vehicle_types')->ignore($this->vehicleTypesId),
            ],

            'vehicle_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_types')->ignore($this->vehicleTypesId),
            ],

            'vehicle_profile_pic' => [
                'sometimes',
                'nullable',
                'file',
                'image',
                'mimes:jpeg,jpg,png,bmp,tiff,gif,svg',
                'max:20480'
            ]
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