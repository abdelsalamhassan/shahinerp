<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleOwnerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleOwner_id'  =>'required|integer|exists:vehicle_owners,id',
            'vehicle_owner_name_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_owners')->ignore($this->vehicleOwner_id),
            ],
            'vehicle_owner_name_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_owners')->ignore($this->vehicleOwner_id),
            ],
            'vehicle_owner_identity' => [
                'required',
                'numeric',
                'digits:10'
                // Rule::unique('vehicle_owners')->ignore($this->vehicleOwner_id)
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
