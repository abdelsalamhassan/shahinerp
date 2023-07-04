<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoutesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'tripRoute_id'  =>'required|integer|exists:routes,id',
            'start_location'      => "required|integer|unique:routes,start_location,{$this->tripRoute_id},id,end_location,{$this->end_location}",
            'end_location'        => "required|integer|unique:routes,end_location,{$this->tripRoute_id},id,start_location,{$this->start_location}",
            'going_distance'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'incoming_distance'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'total_distance'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'price_for_liter'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'total_liter'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'normal_trip_cost'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'consumption_rate'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'extra_cost'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            //'extra_cost_value'    => 'required|numeric|min:0.01',
            'extra_cost_value'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'rounding_value'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'extra_trip_cost'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
            ],
            'total_cost'      => [
                'required',
                'numeric',
                'min:0.01',
                Rule::unique('routes')->ignore($this->tripRoute_id),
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
