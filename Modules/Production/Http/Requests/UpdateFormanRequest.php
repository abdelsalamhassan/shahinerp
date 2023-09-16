<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class UpdateFormanRequest extends FormRequest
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
            'foreman_id'    => "bail|required|integer|exists:foremen,id",
            'area_id'       => 'bail|required|array|exists:areas,id',
            'user_id'       => 'required|exists:users,id',
            Rule::unique('foremen')->where(function ($query){
                return $query->where('user_id', $this->user_id);
            })->ignore($this->foremen_id),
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
