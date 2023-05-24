<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeklaFileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'contract_id' =>[
                'required',
                'integer',
                'exists:Contract,ContractID'
            ],
            
            'zone_name'=> [
                'required',
                'string',
                'max:190'
            ],
            
            'building_name'=> [
                'required',
                 'string',
                'max:190',
            ],

            'tekla_file' => [
                'required',
                'file',
                'mimes:xlsx,doc,pdf',
                'max:1024'
            ],

            'tekla_file_notes' => [
                'string',
                'nullable'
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