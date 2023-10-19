<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleInsurancePoliciesRequest extends FormRequest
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
            'policy_number'         =>'required|string|unique:vehicle_insurance_policies|max:190',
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
