<?php

namespace Modules\Vms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseInvoiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'invoice_number'        => 'required|string',
            'invoice_date'          => 'required|date|before:tomorrow',
            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
            'invoice_attachment'    => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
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
