<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePurchaseInvoiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'invoice_id'            =>'required|integer|exists:purchase_invoices,id',
            'invoice_number'        => [
                    'required',
                    'string',
                   // Rule::unique('purchase_invoices')->ignore($this->invoice_id)
                    ],
            'invoice_date'          => 'required|date|before:tomorrow',
            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
            'invoice_attachment'    => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'invoice_notes'         => 'string|nullable'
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
