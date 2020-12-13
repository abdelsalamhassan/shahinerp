<?php

namespace Modules\Maintenance\Http\Controllers;

use App\Tax;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Entities\MaintenanceServices;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Http\Requests\CreateInvoiceItemRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;

class MaintenanceEntriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Store Entries', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Maintenance Entries';
        $entries = MaintenanceEntry::whereHas(
            'MaintenanceInvoice', function ($query) {
                $query->where('is_finance_approved', 1);
            }
        )->with(['item', 'PurchaseRequest', 'MaintenanceInvoice'])->get();
        $maintenance_requests = MaintenanceRequest::with(['machine'])->get();

        $services = MaintenanceServices::all();

        return view('maintenance::entries.index', compact('pageTitle', 'entries', 'maintenance_requests', 'services'));
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceEntry $entry)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Entries', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Entry Transactions';
        $entry = $entry->load(['issues', 'allocations']);


        return view('maintenance::entries.details', compact('pageTitle', 'entry'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function addInvoiceItem(CreateInvoiceItemRequest $request, MaintenanceInvoice $purchaseInvoice)
    {
        ////////////////////Create Serialize Entry Code //////////////////////////////////////////////////
        $code = date('Y').date('m').str_pad(1 + MaintenanceEntry::withTrashed()->where('created_at', 'like', date('Y-m').'-%')->count(), 5, '0', STR_PAD_LEFT);
        $item_description = MaintenanceItem::find($request->item_id)->item_description;

        //////////////////////////// Taxes Filtration //////////////////////////////////////////
        $invoiceTax = $purchaseInvoice->invoiceTaxes;
        $entryTax = Tax::find($request->tax);
        $taxes = $entryTax ?  $invoiceTax->merge($entryTax)->groupBy('tax_type') : $invoiceTax->groupBy('tax_type') ;

        
          //////////////////////////// Taxes Total Type Calculations //////////////////////////////////////////
        $percentageTaxes= @$taxes['Percentage'] ? $taxes['Percentage']->sum('tax') : 0 ;
        $fixedTaxes = @$taxes['Fixed'] ? $taxes['Fixed']->sum('tax') : 0 ;

        //Caculate Amont Of Percentage Vat
        $vatPercentageAmount =    $request->total_with_discount*$percentageTaxes/100 ; 
        //Caculate Cost Of All Vat
        $vatTotalAmount = $vatPercentageAmount + $fixedTaxes ; 

        //Caculate Percentage Of All Vat
        $vatTotalPercentage = $request->total_with_discount ?  $vatTotalAmount/$request->total_with_discount*100 : 0 ; 
        //Caculate Total Price With Vat
        $totalWithVat = $vatTotalAmount + $request->total_with_discount ; 

        //// Begain DB Game 
        $entry = new MaintenanceEntry();
        $entry->code = $code;
        $entry->entry_code = $item_description.' '.$code;
        $entry->item_id = $request->item_id;
        $entry->request_id = $request->request_id;
        $entry->invoice_id = $purchaseInvoice->id;
        $entry->primary_unit_quantity = $request->primary_unit_quantity;
        $entry->unit_quantity_coefficient = $request->unit_quantity_coefficient;
        $entry->secondary_unit_quantity = $request->secondary_unit_quantity;
        $entry->primary_unit_price = $request->primary_unit_price;
        $entry->secondary_unit_price = $request->secondary_unit_price;
        $entry->total_price = $request->total_price;
        $entry->expiry_date = $request->expiry_date;
        $entry->entry_notes = $request->entry_notes;
        $entry->added_by = Auth::user()->id;
        $entry->storage_id = $request->storage;
        $entry->shelve_id = $request->shelve;
        $entry->pr_paper_serial = $request->pr_paper_serial;


        //// Calculate VAT And Discount For one Entry which in Entry type Scale
        $entry->total_price = $request->total_price;
        $entry->discount = $request->discount;
        $entry->price_discount = $request->total_with_discount;
        $entry->vat_amount = $vatTotalAmount;
        $entry->vat_percentage = $vatTotalPercentage;
        $entry->price_with_taxes =  $totalWithVat;
       
        
        //// Calculate VAT And Discount To INCREASE amounts in Invoices which in Invoice type Scale
        $purchaseInvoice->total_amount +=  $request->total_price;
        $purchaseInvoice->price_discount += $request->total_with_discount;
        $purchaseInvoice->vat_amount +=  $vatTotalAmount;
        $purchaseInvoice->price_with_vat +=  $totalWithVat;
        $purchaseInvoice->vat_percentage = $purchaseInvoice->vat_amount/$purchaseInvoice->price_discount *100;
      

        try {
            DB::beginTransaction();
            $entry->save();
            if($request->tax)
            {
                $entry->entryTaxes()->attach($request->tax);
            }
            $purchaseInvoice->save();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية إضافة الصنف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الصنف'])->withInput($request->input());
        }

        
    }

    public function addInvoiceService(Request $request,MaintenanceInvoice $purchaseInvoice)
    {

        $request->validate([
            'service_description'       => 'required|string',
            'request_id'                => 'nullable|integer|exists:purchase_requests,id',//required
            'primary_unit_quantity' => 'required|numeric|min:0.0001',
            ////////////////////////////////  item Convertion Rate for Units  /////////////////////
            'unit_quantity_coefficient' => [
                'required',
                'numeric',
                'min:0.0001',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value <= 1 && ($request->item_primary_unit_id != $request->item_secondary_unit_id)) {
                        $fail('Unit Quantity Coefficient Must Be Greater than  One Due to Units of Item Not Equal && معامل التحويل يجب أن يكون أكبر من 1 لأن وحدات التخزين مختلفة');
                    }else if($value != 1 && ($request->item_primary_unit_id == $request->item_secondary_unit_id))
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
            ////////////////////////////////  Total Price Convertion Rate for Units  ////////////////////////////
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

        ]);

        $service = new MaintenanceServices();
        $service->request_id = $request->request_id;
        $service->service_description = $request->service_description;
        $service->pr_paper_serial = $request->pr_paper_serial;
        $service->invoice_id = $purchaseInvoice->id;
        $service->primary_unit_quantity = $request->primary_unit_quantity;
        $service->unit_quantity_coefficient = $request->unit_quantity_coefficient;
        $service->secondary_unit_quantity = $request->secondary_unit_quantity;
        $service->primary_unit_price = $request->primary_unit_price;
        $service->secondary_unit_price = $request->secondary_unit_price;
        $service->total_price = $request->total_price;
        $service->service_notes = $request->service_notes;
        $service->added_by = Auth::user()->id;


        try{
            DB::beginTransaction();
            $service->save();
            $purchaseInvoice->save();
            DB::commit();

            return back()->with('success_msg','تمت عملية إضافة الخدمة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الخدمة'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function deleteInvoiceItem(MaintenanceEntry $invoiceItem)
    {
        if (!(Auth::user()->hasPermission('Maintenance Invoice Items', 'Delete'))) {
            abort(403);
        }else if($invoiceItem->maintenanceInvoice->is_saved){
            return back()->withErrors(['error_msg' => 'You Can Not Delete Saved Invoice']);

        }
            $invoiceItem->maintenanceInvoice->total_amount   -= $invoiceItem->total_price;
            $invoiceItem->maintenanceInvoice->price_discount -= $invoiceItem->price_discount;
            $invoiceItem->maintenanceInvoice->vat_amount     -= $invoiceItem->vat_amount;
            $invoiceItem->maintenanceInvoice->vat_percentage -= $invoiceItem->vat_percentage;
            $invoiceItem->maintenanceInvoice->price_with_vat -= $invoiceItem->price_with_taxes;
        try {
            DB::beginTransaction();
            $invoiceItem->maintenanceInvoice->save();
            $invoiceItem->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }


    public function deleteInvoiceService(MaintenanceServices $invoiceService)
    {
        if (!(Auth::user()->hasPermission('Maintenance Invoice Items', 'Delete'))) {
            abort(403);
        } else if ($invoiceService->maintenanceInvoice->is_saved) {

            return back()->withErrors(['error_msg' => 'You Can Not Delete Saved Invoice']);

        }

//        $invoiceService->maintenanceInvoice->total_amount   -= $invoiceService->total_price;
//        $invoiceService->maintenanceInvoice->price_discount -= $invoiceService->price_discount;
//        $invoiceService->maintenanceInvoice->vat_amount     -= $invoiceService->vat_amount;
//        $invoiceService->maintenanceInvoice->vat_percentage -= $invoiceService->vat_percentage;
//        $invoiceService->maintenanceInvoice->price_with_vat -= $invoiceService->price_with_taxes;
        try {
            DB::beginTransaction();
//            $invoiceService->maintenanceInvoice->save();
            $invoiceService->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }

    }

    public function getByStorage(Request $request)
    {
        $shelves = MaintenanceShelve::where('maintenance_storage_id', $request->storage)->get();
        return response()->json($shelves);
    }

   
    
}
