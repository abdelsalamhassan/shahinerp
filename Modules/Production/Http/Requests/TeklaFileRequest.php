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
            'contract_id'       => 'required|integer|exists:Contract,ContractID',
            'zone_id'           => 'required|integer'.(($this->zone_id!=-1)?'|exists:zones,id':''),
            'building_id'       => 'required|integer'.(($this->building_id!=-1)?'|exists:buildings,id':''),
            'zone_name'         => 'required_if:zone_id,-1|nullable|string|max:190',
            'building_name'     => 'required_if:building_id,-1|nullable|string|max:190',
            'tekla_file'        => 'required|file|mimes:xlsx,doc,pdf|max:1024',
            /*'tekla_file'        => 'required_without:part_list_file|file|mimes:xlsx,doc,pdf|max:1024',
            'part_list_file'    => 'required_without:tekla_file|file|mimetypes:text/plain|max:1024',*/
            'tekla_file_notes'  => 'string|nullable',
            'check_no_revision'  => 'sometimes|boolean'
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
