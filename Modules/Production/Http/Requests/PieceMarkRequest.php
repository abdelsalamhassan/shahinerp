<?php

namespace Modules\Production\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Production\Http\Traits;

class PieceMarkRequest extends FormRequest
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
            'building_id'      => 'required|integer|exists:buildings,id',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            'length_id'  => 'required|integer|exists:lengths,id',
            // 'piece_mark_name'  => 'required|string|unique:piece_marks,name',
            'name'           => [
                'required',
                'min:3',
                'string',
                Rule::unique('piece_marks')->where(function ($query){
                    return $query->where('building_id', $this->building_id)->where('length_id',$this->length_id);
                }),
            ],
            'area'             => 'required|numeric|min:0.01',
            'weight'           => 'required|numeric|min:0.01',
            'is_painted'       => 'sometimes|required|boolean',
            'is_galvanized'    => 'sometimes|required|boolean',
            'is_fitup'         => 'sometimes|required|boolean',
            'piece_quantity'  => 'required|integer|min:1'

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
