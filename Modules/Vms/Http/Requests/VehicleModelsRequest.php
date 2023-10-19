<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleModelsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_trademark_id'=>[
                'required',
                'integer',
                'exists:vehicle_trademarks,id'
            ],
            

            'vehicle_model_ar'=>[
                'required',
                'max:190',
                Rule::unique('vehicle_models')->ignore($this->id),
            ],

            'vehicle_model_en'=>[
                'required',
                'max:190',
                Rule::unique('vehicle_models')->ignore($this->id),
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