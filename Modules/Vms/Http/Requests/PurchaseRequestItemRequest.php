<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequestItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'store_item_id' => [
                'required',
                'integer' ,
                'exists:store_items,id'
            ],
            
            'vehicle_id' => [
                'integer',
                'nullable',
                'exists:vehicles,id'
            ],

            'item_notes' =>[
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