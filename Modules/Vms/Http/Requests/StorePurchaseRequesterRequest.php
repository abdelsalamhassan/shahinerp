<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseRequesterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'purchase_requester_ar' => [
                'required',
                'max:190',
                Rule::unique('store_purchase_requesters')->ignore($this->id),
            ],

            'purchase_requester_en' => [
                'required',
                'max:190',
                Rule::unique('store_purchase_requesters')->ignore($this->id),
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