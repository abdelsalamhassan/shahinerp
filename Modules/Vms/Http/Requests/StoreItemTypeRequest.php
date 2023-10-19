<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_classification_id' => [
                'required',
                'integer',
                'exists:store_item_classifications,id'
            ],
            
            'item_type_ar' => [
                'required',
                'max:190',
                Rule::unique('store_item_types')->ignore($this->id),
            ],

            'item_type_en' => [
                'required',
                'max:190',
                Rule::unique('store_item_types')->ignore($this->id),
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