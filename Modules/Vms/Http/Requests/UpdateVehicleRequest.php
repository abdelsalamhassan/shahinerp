<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if(Auth::user()->hasPermission('Vehicles Data','Update')) {
            return [
                //
                'vehicle_id' => 'required|integer|exists:vehicles,id',
                'vehicle_type_id' => 'required|integer|exists:vehicle_types,id',
                'vehicle_trademark_id' => 'required|integer|exists:vehicle_trademarks,id',
                'vehicle_model_id' => 'required|integer|exists:vehicle_models,id',
                'vehicle_color_id' => 'required|integer|exists:vehicle_colors,id',
                'vehicle_manufacturing_year' => 'nullable|integer|between:1970,' . date('Y'),
                'vehicle_status_id' => 'required|integer|exists:vehicle_statuses,id',
                'vehicle_plate_char_en' => [
                    'required',
                    'string',
                    'alpha',
                    'size:3',
                    function ($attribute, $value, $fail) {
                        $value = strtoupper($value);

                        $is_valid_chars = (strlen($value) === strspn($value, "ABJDRSXTEGKLZNHUVMI"));
                        if (!$is_valid_chars) {
                            $fail($attribute . ' has invalid Alphabets');
                        }
                    }
                ],
                'vehicle_plate_no_en' => 'required|integer|gt:0|lt:10000',
                'vehicle_plate_char_ar' => [
                    'required',
                    'string',
                    'required_with:vehicle_plate_char_en',
                    function ($attribute, $value, $fail) {
                        $en_letters_arr = ['A', 'B', 'J', 'D', 'R', 'S', 'X', 'T', 'E', 'G', 'K', 'L', 'Z', 'N', 'H', 'U', 'V', 'M', 'I'];
                        $ar_letters_arr = ['ا', 'ب', 'ح', 'د', 'ر', 'س', 'ص', 'ط', 'ع', 'ق', 'ك', 'ل', 'م', 'ن', 'هـ', 'و', 'ى'];

                        $en_letters = strtoupper(request('vehicle_plate_char_en'));
                        $en_letters_split = str_split($en_letters);

                        $text_ar = '';
                        for ($i = count($en_letters_split) - 1; $i >= 0; $i--) {
                            $char = $en_letters_split[$i];
                            /* $ar_key = $ar_letters_arr[array_search($char,$en_letters_arr)];
                             if(strlen($text_ar) ==0){
                                 $text_ar .= $ar_key;
                             }else{
                                 $text_ar .= ' '.$ar_key;
                             }*/
                            $index = array_search($char, $en_letters_arr);
                            if (false !== $index) {
                                if ($index >= 0 && $index < count($ar_letters_arr)) {
                                    $ar_key = $ar_letters_arr[$index];
                                    if (strlen($text_ar) == 0) {
                                        $text_ar .= $ar_key;
                                    } else {
                                        $text_ar .= ' ' . $ar_key;
                                    }
                                } else {
                                    $text_ar = $en_letters;
                                    break;
                                }
                            }
                        }
                        if ($text_ar !== $value) {
                            $fail($attribute . ' Arabic plate alphabits does not match english one');
                        }
                    }
                ],
                'vehicle_plate_no_ar' => [
                    'required',
                    'string',
                    'required_with:vehicle_plate_no_en',
                    'min:1',
                    'max:4',
                    function ($attribute, $value, $fail) {
                        $en_digits_arr = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10'];
                        $ar_digits_arr = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '١٠'];

                        $en_letters = request('vehicle_plate_no_en');
                        $en_letters_split = str_split($en_letters);

                        $text_ar = '';
                        for ($i = 0; $i < count($en_letters_split); $i++) {
                            $char = $en_letters_split[$i];
                            $ar_key = $ar_digits_arr[array_search($char, $en_digits_arr)];
                            $text_ar .= $ar_key;
                        }
                        if ($text_ar !== $value) {
                            $fail($attribute . ' Arabic plate number does not match english one');
                        }
                    }
                ],
                'vehicle_GPS_serial' => 'string|nullable|max:190',
                'vehicle_driver_id' => 'integer|nullable|exists:vehicle_drivers,id',
                'vehicle_service_location_id' => 'required|integer|exists:vehicle_service_locations,id',
                'vehicle_insurance_policy_id' => 'integer|nullable|exists:vehicle_insurance_policies,id',
                'vehicle_insurance_type_id' => 'integer|nullable|exists:vehicle_insurance_types,id',
                'vehicle_working_status' => 'boolean|nullable',
                'vehicle_owner_id' => 'required|integer|exists:vehicle_owners,id',
                'vehicle_ownership_status_id' => 'required|integer|exists:vehicle_ownership_statuses,id',
                'vehicle_chassis_number' => [
                    'string',
                    'nullable',
                    'max:190',
                    Rule::unique('vehicles')->ignore($this->vehicle_id)
                ],
                'vehicle_engine_number' => [
                    'string',
                    'nullable',
                    'max:190',
                    Rule::unique('vehicles')->ignore($this->vehicle_id)
                ],
                'vehicle_gear_number' => [
                    'string',
                    'nullable',
                    'max:190',
                    Rule::unique('vehicles')->ignore($this->vehicle_id)
                ],
                /*'vehicle_license_number'                => [
                    'string',
                    'nullable',
                    'max:190',
                    Rule::unique('vehicles')->ignore($vehicle->id)
                ],*/
                'vehicle_weight' => 'integer|nullable|min:1',
                'vehicle_serial_number' => [
                    'string',
                    'nullable',
                    'digits_between:1,15',
                    Rule::unique('vehicles')->ignore($this->vehicle_id)
                ],
                'vehicle_license_end_date' => 'date|nullable',
                'vehicle_periodic_inspection_end_date' => 'date|nullable',
                'vehicle_balance_card_start_date' => 'date|nullable|before:vehicle_balance_card_end_date',
                'vehicle_balance_card_end_date' => 'date|nullable|required_with:vehicle_balance_card_start_date|after:vehicle_balance_card_start_date',
                'vehicle_current_price' => 'numeric|nullable|min:0',
                'vehicle_notes' => 'string|nullable'
            ];
        }else if(Auth::user()->hasPermission('Edit Vehicles Dates','Update')){
            return [
                'vehicle_id' => 'required|integer|exists:vehicles,id',
                'vehicle_license_end_date'              => 'date|nullable',
                'vehicle_periodic_inspection_end_date'  => 'date|nullable',
                'vehicle_balance_card_start_date'       => 'date|nullable|before:vehicle_balance_card_end_date',
                'vehicle_balance_card_end_date'         => 'date|nullable|required_with:vehicle_balance_card_start_date|after:vehicle_balance_card_start_date'
            ];
        }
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
