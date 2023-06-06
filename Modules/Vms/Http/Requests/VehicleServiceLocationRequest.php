<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleServiceLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_service_location_ar'      =>'required|unique:vehicle_service_locations|max:190',
            'vehicle_service_location_en'      =>'required|unique:vehicle_service_locations|max:190',
           // Rule::unique('vehicle_service_locations')->ignore($this->id),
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
