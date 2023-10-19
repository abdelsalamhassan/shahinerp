<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrafficViolationsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'violation_type_id' => [
                'required',
                'integer',
                'exists:traffic_violation_types,id'
            ],
            
            'violation_number' => [
                'required',
                'max:190',
                Rule::unique('traffic_violations')->ignore($this->id),
            ],

            'violation_date' => [
                'required',
                'date'
            ],

            'vehicle_id' => [
                'required',
                'integer',
                'exists:vehicles,id'
            ],

            'driver_id' => [
                'required',
                'integer',
                'exists:vehicle_drivers,id'
            ],

            'violation_value' => [
                'required',
                'numeric',
                'min:1'
            ],

            'is_paid' => [
                'boolean'
            ],

            'violation_notes' => [
                'string',
                'nullable'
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