<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleMaintenanceJobOrderRequest extends FormRequest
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
            
            'km_reading' => [
                'required',
                'integer',
                'min:1'
            ],
            
            'driver_id' => [
                'required',
                'integer',
                'exists:vehicle_drivers,id'
            ],

            'job_order_attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpeg,jpg,png,bmp',
                'max:20480'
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