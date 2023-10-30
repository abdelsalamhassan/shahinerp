<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleInsurancePoliciesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'insurance_company_id'  =>'required|integer|exists:vehicle_insurance_companies,id',
            'vehicleInsurancePolicy_id'  =>'required|integer|exists:vehicle_insurance_policies,id',
            'policy_number'         => [
                'required',
                'string',
                'max:190',
                Rule::unique('vehicle_insurance_policies')->ignore($this->vehicleInsurancePolicy_id)
            ],
            'start_date'            =>'required|date|before:expiry_date',
            'expiry_date'           =>'required|date|after:start_date'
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
