<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleInsuranceTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleInsuranceType_id'  =>'required|integer|exists:vehicle_insurance_types,id',
            'vehicle_insurance_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_types')->ignore($this->vehicleInsuranceType_id),
            ],
            'vehicle_insurance_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_types')->ignore($this->vehicleInsuranceType_id),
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
