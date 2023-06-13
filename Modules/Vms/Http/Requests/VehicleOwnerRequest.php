<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleOwnerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_owner_name_ar'      =>'required|unique:vehicle_owners|max:190',
            'vehicle_owner_name_en'      =>'required|unique:vehicle_owners|max:190',
            // 'vehicle_owner_identity'         =>'required|numeric|digits:10|unique:vehicle_owners',
            'vehicle_owner_identity'         =>'required|numeric|digits:10'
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
