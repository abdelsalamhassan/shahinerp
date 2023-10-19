<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleOwnershipStatusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_ownership_status_ar'=>'required|unique:vehicle_ownership_statuses|max:190',
            'vehicle_ownership_status_en'=>'required|unique:vehicle_ownership_statuses|max:190'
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
