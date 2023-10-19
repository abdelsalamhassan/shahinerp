<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleServiceLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleServiceLocation_id'  =>'required|integer|exists:vehicle_service_locations,id',
            'vehicle_service_location_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_service_locations')->ignore($this->vehicleServiceLocation_id),
            ],
            'vehicle_service_location_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_service_locations')->ignore($this->vehicleServiceLocation_id),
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
