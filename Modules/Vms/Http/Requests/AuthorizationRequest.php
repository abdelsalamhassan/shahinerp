<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorizationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            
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

            'start_date' => [
                'required',
                'date',
                'before:end_date'
            ],
            
            'end_date' => [
                'required',
                'date',
                'required_with:start_date',
                'after:start_date'
            ],

            'is_international' => [
                'boolean',
            ],
            
            'notes' => [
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