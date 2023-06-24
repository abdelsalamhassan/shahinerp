<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreparedPartsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'job_id' =>[
                'required',
                'integer' ,
                'exists:jobs,id'
            ],
            
            'profile_size_id'=>[
                'required',
                'integer' ,
                'exists:profile_sizes,id'
            ] ,
            
            
            'length_id'=>[
                'required',
                'integer' ,
                'exists:lengths,id'
            ],

            'quantity'=>[
                'required',
                'integer',
                'min:1'
            ]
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