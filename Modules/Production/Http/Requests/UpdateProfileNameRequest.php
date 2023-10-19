<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class UpdateProfileNameRequest extends FormRequest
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
            'profileName_id'   => "bail|required|integer|exists:profile_names,id",
            'name'=> [
                'required',
                'string',
                'min:3',
                Rule::unique('profile_names')->where(function ($q){
                    $q->where('name',$this->name);
                })->ignore($this->profileName_id ?? 0)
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
