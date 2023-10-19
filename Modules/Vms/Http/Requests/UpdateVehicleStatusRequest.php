<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleStatusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleStatus_id'  =>'required|integer|exists:vehicle_statuses,id',
            'vehicle_status_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_statuses')->ignore($this->vehicleStatus_id),
            ],
            'vehicle_status_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_statuses')->ignore($this->vehicleStatus_id),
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
