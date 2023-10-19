<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleOwnershipStatusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleOwnershipStatus_id'  =>'required|integer|exists:vehicle_ownership_statuses,id',
            'vehicle_ownership_status_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_ownership_statuses')->ignore($this->vehicleOwnershipStatus_id),
            ],
            'vehicle_ownership_status_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_ownership_statuses')->ignore($this->vehicleOwnershipStatus_id),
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
