<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_type_id'=>[
                'required',
                'integer',
                'exists:store_item_types,id'
            ],
            
            'item_code'=>[
                'required',
                'string',
                'max:190',
                'unique:store_items,item_code,'.$this->id,
            ],
            
            'item_trademark_id'=>[
                'nullable',
                'integer',
                'exists:store_item_trademarks,id'
            ],
            
            'item_specifications'=> [
                'nullable',
                'string',
                'max:190'
            ],

            'item_unit_id'=> [
                'required',
                'integer',
                'exists:store_item_units,id'
            ],

            'maximum_quantity'=> [
                'integer',
                'nullable',
                'min:1'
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