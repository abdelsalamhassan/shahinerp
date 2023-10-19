<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleTreadmarkRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_trademark_ar'=>[
                'required',
                'max:190',
                Rule::unique('vehicle_trademarks')->ignore($this->id),
            ],
            
            'vehicle_trademark_en'=>[
                'required',
                'max:190',
                Rule::unique('vehicle_trademarks')->ignore($this->id),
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