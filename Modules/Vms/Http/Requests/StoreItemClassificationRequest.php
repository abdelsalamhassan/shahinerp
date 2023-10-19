<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class StoreItemClassificationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_classification_ar' => [
                'required',
                'max:190',
                Rule::unique('store_item_classifications')->ignore($this->id),
            ],

            'item_classification_en' => [
                'required',
                'max:190',
                Rule::unique('store_item_classifications')->ignore($this->id),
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