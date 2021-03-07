<?php

namespace Modules\Maintenance\Http\Controllers;

use Modules\Management\Entities\Tax;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestService;
use Modules\Maintenance\Entities\MaintenanceServiceInvoice;
use Modules\Maintenance\Entities\MaintenanceServiceInvoices;
use Modules\Maintenance\Entities\MaintenanceServices;

class MaintenanceServiceInvoiceController extends Controller
{

    public function addInvoiceService(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
//        dd($request->all());

        //////////////////////////// Taxes Filtration //////////////////////////////////////////
        $invoiceTax = $purchaseInvoice->invoiceTaxes;
        $serviceTax = Tax::find($request->s_tax);
        $taxes = $serviceTax ?  $invoiceTax->merge($serviceTax)->groupBy('tax_type') : $invoiceTax->groupBy('tax_type') ;


        //////////////////////////// Taxes Total Type Calculations //////////////////////////////////////////
        $percentageTaxes= @$taxes['Percentage'] ? $taxes['Percentage']->sum('tax') : 0 ;
        $fixedTaxes = @$taxes['Fixed'] ? $taxes['Fixed']->sum('tax') : 0 ;

        //Caculate Amont Of Percentage Vat
        $vatPercentageAmount =    $request->s_total_with_discount*$percentageTaxes/100 ;
        //Caculate Cost Of All Vat
        $vatTotalAmount = $vatPercentageAmount + $fixedTaxes ;

        //Caculate Percentage Of All Vat
        $vatTotalPercentage = $request->s_total_with_discount ?  $vatTotalAmount/$request->s_total_with_discount*100 : 0 ;
        //Caculate Total Price With Vat
        $totalWithVat = $vatTotalAmount + $request->s_total_with_discount ;

        $serviceExists = count($purchaseInvoice->services()->where('service_id', '=', $request->service_id)->get());

        $request->validate([
            'request_id' => 'nullable|integer|exists:purchase_requests,id',//required
//            'service_id' => 'integer|exists:maintenance_services,id',//required
            'service_id' => [
                'required',
                'integer',
                'exists:maintenance_services,id',
                function ($attribute, $value, $fail) use ($serviceExists) {
                    if($serviceExists){
                        $fail('Service Dublicated in Same Invoice  && هذه الخدمه موجود مسبقا فى الفاتورة');
                    }
                },
            ],
            's_pr_paper_serial' => 'required',
            's_unit_quantity' => 'required|numeric|min:0.0001',
            's_unit_quantity_price' => 'required|numeric|min:0.0001',
//            's_total_price' => 'required|numeric|min:0.0001',
            's_total_price' => [
                'required',
                'numeric',
                'min:0.0001',
                'required_with:s_unit_quantity,s_unit_quantity_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->s_unit_quantity * $request->s_unit_quantity_price)) {
                        $fail('Total Price Not Correct');
                    }
                },
            ],
            's_discount' => 'required_with:s_discounted|numeric|min:0',
            's_total_with_discount' =>[
                'required_with:s_discount,s_total_price',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->s_total_price - $request->s_discount)) {
                        $fail('Total Price With Discount Is Not Correct');
                    }
                },
            ],
            's_tax'=>[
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
            'entry_notes' => 'string|nullable',

        ]);

        $service = new MaintenanceServiceInvoice();
//        $service->request_id = $request->request_id;
        $service->service_id = $request->service_id;
        $service->s_pr_paper_serial = $request->s_pr_paper_serial;
        $service->maintenance_machine_id = $request->maintenance_machine_id;
        $service->s_invoice_id = $purchaseInvoice->id;
        $service->s_unit_quantity = $request->s_unit_quantity;
        $service->s_unit_quantity_price = $request->s_unit_quantity_price;
        $service->s_total_price = $request->s_total_price;
        $service->s_discount = $request->s_discount;
        $service->s_total_with_discount = $request->s_total_with_discount;
//        $service->s_price_with_vat = $request->s_price_with_vat;
//        $service->s_vat_price = $request->s_vat_price;
        $service->s_vat_total_price = $request->s_vat_total_price;
        $service->service_notes = $request->service_notes;
        $service->s_vat_price = $vatTotalAmount;
        $service->vat_percentage = $vatTotalPercentage;
        $service->s_price_with_vat = $totalWithVat;

        $service->added_by = Auth::user()->id;


        //// Calculate VAT And Discount To INCREASE amounts in Invoices which in Invoice type Scale
        $purchaseInvoice->total_amount +=  $request->s_total_price;
        $purchaseInvoice->price_discount += $request->s_total_with_discount;
        $purchaseInvoice->vat_amount +=  $vatTotalAmount;
        $purchaseInvoice->price_with_vat +=  $totalWithVat;
        $purchaseInvoice->vat_percentage = $vatTotalPercentage;
        $purchaseInvoice->vat_percentage = $purchaseInvoice->vat_amount/$purchaseInvoice->price_discount *100;





        try {
            DB::beginTransaction();
            $service->save();
            if($request->s_tax)
            {
                $service->serviceTaxes()->attach($request->s_tax);
            }
            $purchaseInvoice->save();

            DB::commit();

            return back()->with('success_msg', 'تمت عملية إضافة الخدمة بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الخدمة'])->withInput($request->input());
        }
    }


    public function deleteInvoiceService(MaintenanceServiceInvoice $invoiceService)
    {
        if (!(Auth::user()->hasPermission('Maintenance Invoice Items', 'Delete'))) {
            abort(403);
        } else if ($invoiceService->maintenanceInvoice->is_saved) {

            return back()->withErrors(['error_msg' => 'You Can Not Delete Saved Invoice']);

        }

        $invoiceService->MaintenanceInvoice->total_amount   -= $invoiceService->s_total_price;
        $invoiceService->MaintenanceInvoice->price_discount -= $invoiceService->s_total_with_discount;
        $invoiceService->MaintenanceInvoice->vat_amount     -= $invoiceService->s_vat_price;
        $invoiceService->MaintenanceInvoice->vat_percentage -= $invoiceService->vat_percentage;
        $invoiceService->MaintenanceInvoice->price_with_vat -= $invoiceService->s_vat_total_price;

        
//        dd(  $invoiceService->MaintenanceInvoice->price_with_vat);

        try {
            DB::beginTransaction();
            $invoiceService->MaintenanceInvoice->save();
            $invoiceService->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }

    }

}


