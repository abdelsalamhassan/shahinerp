<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleColorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_color_ar'      =>'required|unique:vehicle_colors|max:190',
            'vehicle_color_en'      =>'required|unique:vehicle_colors|max:190',
            'vehicle_color_hex'     => [
                'required',
                'max:7',
                'unique:vehicle_colors',
                Rule::unique('vehicle_colors')->ignore($this->id),
                function ($attribute, $value, $fail) {
                    $hash_char  = substr($value,0,1);
                    $hex_num    = substr($value,1);
                    if (!($hash_char === '#' && ctype_xdigit($hex_num))) {
                        $fail($attribute.' is not a valid color code.');
                    }
                }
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
