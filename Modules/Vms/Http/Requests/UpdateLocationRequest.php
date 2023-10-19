<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'city_id'  =>'required|integer|exists:vehicle_insurance_companies,id',
            'location_id'  =>'required|integer|exists:locations,id',
            'location_name_ar' => [
                'required',
                'max:190',
                Rule::unique('locations')->ignore($this->location_id),
            ],
            'location_name_en' => [
                'required',
                'max:190',
                Rule::unique('locations')->ignore($this->location_id),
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
