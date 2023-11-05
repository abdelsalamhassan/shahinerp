<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class UpdatePieceMarkRequest extends FormRequest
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
            'building_id'      => 'bail|required|integer|exists:buildings,id',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            'length_id'  => 'required|integer|exists:lengths,id',
            'pieceMark_id'  => 'required|integer|exists:piece_marks,id',
            'name'           => [
                'required',
                'min:3',
                'string',
                Rule::unique('piece_marks')->where(function ($query){
                return $query->where('building_id', $this->building_id);
            })->ignore($this->pieceMark_id),
            ],
            'area'             => 'required|numeric|min:0.01',
            'weight'           => 'required|numeric|min:0.01',
            'is_painted'       => 'sometimes|required|boolean',
            'is_galvanized'    => 'sometimes|required|boolean',
            'is_fitup'         => 'sometimes|required|boolean',
            'revision_num'     => 'required|integer|min:0',
            'piece_quantity'  => 'integer|min:0'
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
