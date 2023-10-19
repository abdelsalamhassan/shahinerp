<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequestServiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'service_description' => [
                'required' ,
                'string'
            ],
            
            'unit_id' => [
                'required',
                'integer',
                'exists:store_item_units,id'
            ],
            
            'vehicle_id' => [
                'integer',
                'nullable',
                'exists:vehicles,id'
            ],

            'quantity' => [
                'required',
                'integer' ,
                'min:1'
            ],

            'service_notes' => [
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