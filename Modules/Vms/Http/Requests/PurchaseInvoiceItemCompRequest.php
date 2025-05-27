<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseInvoiceItemCompRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'store_item_id'             => 'required|integer|exists:store_items,id',
            'purchase_requester_id'     => 'nullable|integer|exists:store_purchase_requesters,id',
            'purchase_request_id'       => 'nullable|integer|exists:purchase_requests,id',//required
            'vehicle_id'                => 'nullable|integer|exists:vehicles,id',
            'quantity'                  => 'required|numeric|min:0.01',
            'unit_price_without_vat'    => 'required|numeric|min:0.01',
            'vat_percentage'            => 'required|numeric|min:0',
            'unit_price_vat_amount'     => [
                'required',
                'numeric',
                'required_with:vat_percentage,unit_price_without_vat',
                /* function ($attribute, $value, $fail) use ($request) {
                     if ($value != round($request->unit_price_without_vat*$request->vat_percentage/100.00,4)) {
                         $fail($attribute.' is not correct');
                     }
                 }*/
            ],
            'unit_price'                => [
                'required',
                'numeric',
                'min:0.01',
                'required_with:unit_price_without_vat,unit_price_vat_amount',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->unit_price_without_vat+$request->unit_price_vat_amount,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'total_price_without_vat'   => [
                'required',
                'numeric',
                'required_with:quantity,unit_price_without_vat',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price_without_vat,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'total_price'               => [
                'required',
                'numeric',
                'required_with:quantity,unit_price',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'item_notes'                => 'string|nullable'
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
