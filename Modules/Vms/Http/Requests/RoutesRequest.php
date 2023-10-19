<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoutesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'start_location'      => "required|integer|unique:routes,start_location,NULL,id,end_location,{$this->end_location}",
            'end_location'        => "required|integer|unique:routes,end_location,NULL,id,start_location,{$this->start_location}",
            'going_distance'      => 'required|numeric|min:0.01',
            'incoming_distance'   => 'required|numeric|min:0.01',
            'total_distance'      => 'required|numeric|min:0.01',
            'price_for_liter'     => 'required|numeric|min:0.01',
            'total_liter'         => 'required|numeric|min:0.01',
            'normal_trip_cost'    => 'required|numeric|min:0.01',
            'consumption_rate'    => 'required|numeric|min:0.01',
            'extra_cost'          => 'required|numeric|min:0.01',
            'extra_cost_value'    => 'required|numeric|min:0.01',
            'rounding_value'      => 'required|numeric|min:0.01',
            'extra_trip_cost'     => 'required|numeric|min:0.01',
            'total_cost'          => 'required|numeric|min:0.01',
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
