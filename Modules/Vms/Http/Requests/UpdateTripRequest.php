<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTripRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_driver_id' => 'required|integer|exists:vehicle_drivers,id',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'route_id' => 'required|integer|exists:routes,id',
            'trip_id'  =>'required|integer|exists:trips,id',
            'trip_date' => [
                'required',
                Rule::unique('trips')->ignore($this->trip_id),
            ],
            'total_weight' => [
                'required',
                'numeric',
                'min:0.001',
                Rule::unique('trips')->ignore($this->trip_id),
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
