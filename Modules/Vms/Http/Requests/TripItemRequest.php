<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TripItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'project_id' => "required|integer|unique:trip_items,project_id,NULL,id,trip_id,{$this->route('trip')->id}",
            'cargo_weight' => [
                'required',
                'min:0.001',
               // Rule::unique('trip_items')->ignore($this->id),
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
