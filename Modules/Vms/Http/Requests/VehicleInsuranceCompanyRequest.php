<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleInsuranceCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicle_insurance_company_ar'      =>'required|unique:vehicle_insurance_companies|max:190',
            'vehicle_insurance_company_en'      =>'required|unique:vehicle_insurance_companies|max:190'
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
