<?php

namespace Modules\Maintenance\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;




class CreateInvoiceItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        
        return [
                'item_id' => 'required|integer|exists:maintenance_items,id',
                'request_id' => 'nullable|integer|exists:maintenance_purchase_requests,id',
                'storage' => 'required|integer|exists:maintenance_storages,id',
                'shelve' => 'required|integer|exists:maintenance_shelves,id',
                'primary_unit_quantity' => 'required|numeric|min:0.0001',
                'pr_paper_serial' => 'required|numeric',
                'unit_quantity_coefficient' => 'required|numeric|min:0.0001',
                'secondary_unit_quantity' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,unit_quantity_coefficient',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->unit_quantity_coefficient)) {
                            $fail($attribute.' is not correct');
                        }
                    },
                ],
                'primary_unit_price' => 'required|numeric|min:0.0001',
                'secondary_unit_price' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,primary_unit_price,secondary_unit_quantity',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->primary_unit_price / $request->secondary_unit_quantity)) {
                            $fail($attribute.' is not correct');
                        }
                    },
                ],
                'expiry_date' => 'date|nullable',
                'total_price' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,primary_unit_price',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->primary_unit_price)) {
                            $fail($attribute.' is not correct');
                        }
                    },
                ],
                'entry_notes' => 'string|nullable',
                'discount' => 'required|numeric|min:0',
                'total_with_discount' => [
                                            'required_with:discount,total_price',
                                            'numeric',
                                            function ($attribute, $value, $fail) use ($request) {
                                                if ($value != ($request->total_price - $request->discount)) {
                                                    $fail($attribute.' is not correct');
                                                }
                                            },
                                        ],
                'tax'=>'sometimes|array',
                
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
