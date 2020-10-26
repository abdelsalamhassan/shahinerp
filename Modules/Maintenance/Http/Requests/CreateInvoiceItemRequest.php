<?php

namespace Modules\Maintenance\Http\Requests;

use App\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;







class CreateInvoiceItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoice Items', 'Create')) {
            abort(403);
        }
        /////// Request Segment to Retrive invoice ID due to we Can't to adapt with Dependency Injection Auto wiring here  
        $purchaseInvoice =MaintenanceInvoice::findOrFail((intval(Request::segment(3))>0)?Request::segment(3):Request::segment(4));

        $item = MaintenanceItem::find($request->item_id);
        $purchaseItems = MaintenancePurchaseRequestItem::where(['request_id' => $request->request_id,'item_id' => $request->item_id])->get();
        $itemExists = count($purchaseInvoice->entryItems()->where('item_id', '=', $request->item_id)->get());
    
       
        return [
                'item_id' => [
                    'required',
                    'integer',
                    'exists:maintenance_items,id',
                    function ($attribute, $value, $fail) use ($request,$item,$purchaseItems,$itemExists) {
                        if ($value <= 1 && ($item->item_primary_unit_id != $item->item_secondary_unit_id)) {
                            $fail($attribute.'Unit Quantity Coefficient Must Be Greater than  One Due to Units of Item Not Equal && معامل التحويل يجب أن يكون أكبر من 1 لأن وحدات التخزين مختلفة');
                        }
                        else if($value != 1 && ($item->item_primary_unit_id == $item->item_secondary_unit_id))
                        {
                            $fail('Unit Quantity Coefficient Must Be Equal One Due to Units of Item Equal && معامل التحويل يجب أن تساوى 1 لأن وحدات التخزين متطابقة');
                        //////////////////////////////// Forcing Items to Purchase Request /////////////////////
                        }
                        // else if(!count($purchaseItems))
                        // {
                        //     $fail('Item Not Found in Purchase Request && هذا الصنف غير موجود فى طلب الشراء المختار');
                        // } 
                        //////////////////////////////// Dublicate item in Invoice /////////////////////
                        else if($itemExists){
                            $fail('Item Dublicated in Same Invoice  && هذا الصنف  موجود مسبقا فى الفاتورة');
                        }
                    },
                ],
                'request_id' => 'nullable|integer|exists:maintenance_purchase_requests,id',
                'storage' => 'required|integer|exists:maintenance_storages,id',
                'shelve' => 'required|integer|exists:maintenance_shelves,id',
                'primary_unit_quantity' => 'required|numeric|min:0.0001',
                'pr_paper_serial' => 'required|numeric',

                 ////////////////////////////////  item Convertion Rate for Units  /////////////////////
                'unit_quantity_coefficient' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    function ($attribute, $value, $fail) use ($request,$item) {
                        if ($value <= 1 && ($item->item_primary_unit_id != $item->item_secondary_unit_id)) {
                            $fail($attribute.'معامل التحويل يجب أن يكون أكبر من 1 لأن وحدات التخزين مختلفة');
                        }else if($value != 1 && ($item->item_primary_unit_id == $item->item_secondary_unit_id))
                        {
                            $fail('Unit Quantity Coefficient Must Be Equal One Due to Units of Item Equals && معامل التحويل يجب أن تساوى 1 لأن وحدات التخزين متطابقة');
                        }
                    },
                ],

                 ////////////////////////////////  Secondary Unit Quantity Convertion Rate for Units  /////////////////////
                'secondary_unit_quantity' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,unit_quantity_coefficient',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->unit_quantity_coefficient)) {
                            $fail('Secondary Unit Quantity is not correct');
                        }
                    },
                ],
                'primary_unit_price' => 'required|numeric|min:0.0001',

                 ////////////////////////////////  Secondary Unit Price Convertion Rate for Units  /////////////////////
                'secondary_unit_price' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,primary_unit_price,secondary_unit_quantity',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->primary_unit_price / $request->secondary_unit_quantity)) {
                            $fail('Secondary Unit Price is not correct');
                        }
                    },
                ],
                'expiry_date' => 'date|nullable',

                 ////////////////////////////////  Total Price Convertion Rate for Units  /////////////////////
                'total_price' => [
                    'required',
                    'numeric',
                    'min:0.0001',
                    'required_with:primary_unit_quantity,primary_unit_price',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($value != ($request->primary_unit_quantity * $request->primary_unit_price)) {
                            $fail('Total Price Not Correct');
                        }
                    },
                ],
                'entry_notes' => 'string|nullable',
                'discount' => 'required|numeric|min:0',

                ////////////////////////////////  Total Price Convertion Rate for Units  /////////////////////
                'total_with_discount' => [
                                            'required_with:discount,total_price',
                                            'numeric',
                                            function ($attribute, $value, $fail) use ($request) {
                                                if ($value != ($request->total_price - $request->discount)) {
                                                    $fail('Total Price With Discount Is Not Correct');
                                                }
                                            },
                                        ],
                'tax'=>[
                    'sometimes',
                    'array',
                    //Handling Taxes Select 
                    function ($attribute, $value, $fail) use ($request, $purchaseInvoice) {
                        if (array_intersect($value,Tax::pluck('id')->toArray()) != $value) {
                            $fail('Taxes Not Found Refresh And Choose Correctly');
                        }
                        else if(array_intersect($value,$purchaseInvoice->invoiceTaxes->pluck('id')->toArray())){
                            $fail('Invalid Taxes Refresh Browser And Choose Taxes Correctly');
                        }
                    },
                    ],

                    
                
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
