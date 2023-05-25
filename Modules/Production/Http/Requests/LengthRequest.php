<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;


class LengthRequest extends FormRequest
{
    use Traits\ErrorTrait;
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'value'=> [
                'required',
                'integer',
                'min:0.01',
                Rule::unique('lengths')->where(function ($q){
                    $q->where('value',$this->value);
                })->ignore($this->length_id ?? 0)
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
