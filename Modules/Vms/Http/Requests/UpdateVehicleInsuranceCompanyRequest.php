<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleInsuranceCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vehicleInsuranceCompany_id'  =>'required|integer|exists:vehicle_insurance_companies,id',
            'vehicle_insurance_company_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_companies')->ignore($this->vehicleInsuranceCompany_id),
            ],
            'vehicle_insurance_company_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_companies')->ignore($this->vehicleInsuranceCompany_id),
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
