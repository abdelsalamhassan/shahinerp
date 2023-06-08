<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleDeiversRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'employee_id' => [
                'required' ,
                'numeric' ,
                'digits_between:1,20',
                Rule::unique('vehicle_drivers')->ignore($this->id),
            ],

            'employee_name_ar' => [
                'required',
                'string',
                'max:190',
            ],

            'employee_name_en' => [
                'required',
                'string',
                'max:190',
            ],

            'employee_identity' => [
                'numeric',
                'nullable',
                'digits:10',
                Rule::unique('vehicle_drivers')->ignore($this->id)
            ],

            'employee_mobile_number' => [
                'numeric',
                'nullable',
                'digits:10',
                Rule::unique('vehicle_drivers')->ignore($this->id)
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