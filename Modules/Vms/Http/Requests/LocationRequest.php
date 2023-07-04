<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'city_id'           => 'required|integer|exists:cities,id',
            'location_name_ar'  => "required|unique:locations,location_name_ar,NULL,id,city_id,{$this->city_id}",
            'location_name_en'  => "required|unique:locations,location_name_en,NULL,id,city_id,{$this->city_id}",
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
