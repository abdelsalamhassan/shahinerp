<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class VehicleClassificationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
           // 'vehicleClassificationsId'            =>'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_ar' =>[
                'required',
                'max:190',
                Rule::unique('vehicle_classifications')->ignore($this->id),
            ],

            'vehicle_classification_en' =>[
                'required',
                'max:190',
                Rule::unique('vehicle_classifications')->ignore($this->id),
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