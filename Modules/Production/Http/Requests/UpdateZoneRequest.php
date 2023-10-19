<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class UpdateZoneRequest extends FormRequest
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
            'job_id'         => "bail|required|integer|exists:jobs,id",
            'zone_id'        => "bail|required|integer|exists:zones,id",
            'name'           => [
                'required',
                'min:3',
                'string',
                Rule::unique('zones')->ignore($this->zone_id)->where(function ($query) {
                    return $query->where('job_id', $this->job_id)->where('name', $this->name);
                }),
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
