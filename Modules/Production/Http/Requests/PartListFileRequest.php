<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartListFileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'building_id' => 'required|integer|exists:buildings,id',
            'part_list_file' => 'required|file|mimetypes:text/plain|max:1024',//|mimes:xlsx
            'part_list_file_notes' => 'string|nullable',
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
