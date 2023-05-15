<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class ZoneRequest extends FormRequest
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
            'job_id'           => 'bail|required|exists:jobs,id',
            'name'           => [
                'required',
                'min:3',
                'string',
               // Rule::unique('zones')->ignore(($this->zone_id) ?? 0),
            ],
            //'id' => 'required|integer|exists:jobs'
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
