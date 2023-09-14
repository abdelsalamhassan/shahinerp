<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExternalVehicleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'externalVehicle_id' => 'required|integer|exists:external_vehicles,id',
            'ex_vehicle_type_id'                       => 'required|integer|exists:vehicle_types,id',
            'ex_vehicle_trademark_id'                  => 'required|integer|exists:vehicle_trademarks,id',
            'ex_vehicle_model_id'                      => 'required|integer|exists:vehicle_models,id',
            'ex_vehicle_color_id'                      => 'required|integer|exists:vehicle_colors,id',
            'ex_vehicle_plate_char_en'                 => [
                'required',
                'string',
                'alpha',
                'size:3',
                function ($attribute, $value, $fail) {
                    $value  = strtoupper($value);

                    $is_valid_chars = (strlen($value)===strspn($value,"ABJDRSXTEGKLZNHUVMI"));
                    if (!$is_valid_chars) {
                        $fail($attribute.' has invalid Alphabets');
                    }
                }
            ],
            'ex_vehicle_plate_no_en'                   => 'required|integer|gt:0|lt:10000',
            'ex_vehicle_plate_char_ar'                 => [
                'required',
                'string',
                'required_with:ex_vehicle_plate_char_en',
                function ($attribute, $value, $fail) {
                    $en_letters_arr  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
                    $ar_letters_arr  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];

                    $en_letters = strtoupper(request('ex_vehicle_plate_char_en'));
                    $en_letters_split = str_split($en_letters);

                    $text_ar = '';
                    for($i=count($en_letters_split)-1;$i>=0;$i--){
                        $char = $en_letters_split[$i];
                        /* $ar_key = $ar_letters_arr[array_search($char,$en_letters_arr)];
                         if(strlen($text_ar) ==0){
                             $text_ar .= $ar_key;
                         }else{
                             $text_ar .= ' '.$ar_key;
                         }*/
                        $index = array_search($char,$en_letters_arr);
                        if(false !== $index){
                            if($index >= 0 && $index < count($ar_letters_arr)){
                                $ar_key = $ar_letters_arr[$index];
                                if(strlen($text_ar) ==0){
                                    $text_ar .= $ar_key;
                                }else{
                                    $text_ar .= ' '.$ar_key;
                                }
                            }else{
                                $text_ar = $en_letters;
                                break;
                            }
                        }
                    }
                    if($text_ar!==$value) {
                        $fail($attribute.' Arabic plate alphabits does not match english one');
                    }
                }
            ],
            'ex_vehicle_plate_no_ar'                   => [
                'required',
                'string',
                'required_with:ex_vehicle_plate_no_en',
                'min:1',
                'max:4',
                function ($attribute, $value, $fail) {
                    $en_digits_arr   = ['0','1','2','3','4','5','6','7','8','9','10'];
                    $ar_digits_arr   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];

                    $en_letters = request('ex_vehicle_plate_no_en');
                    $en_letters_split = str_split($en_letters);

                    $text_ar = '';
                    for($i=0;$i<count($en_letters_split);$i++){
                        $char = $en_letters_split[$i];
                        $ar_key = $ar_digits_arr[array_search($char,$en_digits_arr)];
                        $text_ar .= $ar_key;
                    }
                    if($text_ar!==$value) {
                        $fail($attribute.' Arabic plate number does not match english one');
                    }
                }
            ],
            'ex_vehicle_driver_id'                     => 'integer|nullable|exists:vehicle_drivers,id',
            'ex_vehicle_notes'                         => 'string|nullable'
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
