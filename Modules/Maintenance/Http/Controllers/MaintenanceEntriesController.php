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

        return view('maintenance::entries.index', compact('pageTitle', 'entries', 'maintenance_requests'));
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
        if (!Auth::user()->hasPermission('Maintenance Invoice Items', 'Create')) {
            abort(403);
        }

        //////////////////////////////// Forcing Items to Purchase Request /////////////////////

        // Below code has been commented to
        // if ($request->request_id) {
        //     $purchase_items = MaintenancePurchaseRequestItem::where([
        //         'request_id' => $request->request_id,
        //         'item_id' => $request->item_id,
        //     ])->get();
        //     if (!count($purchase_items)) {
        //         return back()->withErrors(['error_msg' => 'هذا الصنف غير موجود فى طلب الشراء المختار']);
        //     }
        // }

        ////////////////////////////////  item Convertion Rate for Units  /////////////////////
       

        $item = MaintenanceItem::find($request->item_id);
        if ($item->item_primary_unit_id != $item->item_secondary_unit_id && $request->unit_quantity_coefficient <= 1) {
            return back()->withErrors(['error_msg' => 'معامل التحويل يجب أن يكون أكبر من 1 لأن وحدات التخزين مختلفة']);
        } elseif ($item->item_primary_unit_id == $item->item_secondary_unit_id && $request->unit_quantity_coefficient != 1) {
            return back()->withErrors(['error_msg' => 'معامل التحويل يجب أن تساوى 1 لأن وحدات التخزين متطابقة']);
        }
        //////////////////////////////// Dublicate item in Invoice /////////////////////
        $item_exists = $purchaseInvoice->entryItems()->where('item_id', '=', $request->item_id)->get();
        if (count($item_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }
        $code = date('Y').date('m').str_pad(1 + MaintenanceEntry::withTrashed()->where('created_at', 'like', date('Y-m').'-%')->count(), 5, '0', STR_PAD_LEFT);
        $item_description = MaintenanceItem::find($request->item_id)->item_description;



        //////////////////////////// Taxes Valdition //////////////////////////////////////////

        $invoiceTax = $purchaseInvoice->invoiceTaxes;
        $entryTax = Tax::find($request->tax);

        
        $taxes = $entryTax ?  $invoiceTax->merge($entryTax)->groupBy('tax_type') : $invoiceTax->groupBy('tax_type') ;

          //////////////////////////// Taxes Calculations //////////////////////////////////////////
        $fixedTaxes = $taxes['Percentage'] ? $taxes['Percentage']->sum('tax') : 0 ;
        $percentageTaxes = $taxes['Fixed'] ? $taxes['Fixed']->sum('tax') : 0 ;


         //Caculate Amont Of Percentage Vat
        $vatPercentageAmount =    $request->total_with_discount*$percentageTaxes/100 ; 

        //Caculate Cost Of All Vat
        $vatTotalAmount = $vatPercentageAmount + $fixedTaxes ; 

        //Caculate Percentage Of All Vat
        $vatAmount = $vatTotalAmount/$request->total_with_discount*100 ; 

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
        $entry->entry_notes = $request->item_notes;
        $entry->added_by = Auth::user()->id;
        $entry->storage_id = $request->storage;
        $entry->shelve_id = $request->shelve;
        $entry->pr_paper_serial = $request->pr_paper_serial;
        $entry->status = $request->status ? $request->status :false ;


        //// Calculate VAT And Discount For one Entry which in normal type
        $entry->total_price = $request->total_price;
        $entry->discount = $request->discount;
        $entry->price_discount = $request->total_price - $request->discount;
        $entry->vat_amount = $vatTotalAmount;
        $entry->vat_percentage = $vatAmount;
        $entry->price_with_taxes =  $totalWithVat;
       
        
        //// Calculate VAT And Discount To INCREASE amounts in Invoices which in normal type
        $purchaseInvoice->total_amount +=  $request->total_price;
        $purchaseInvoice->discount +=  $request->discount;
        $purchaseInvoice->price_discount += $request->total_with_discount;
        $purchaseInvoice->vat_amount +=  $vatTotalAmount;
        $purchaseInvoice->price_with_vat +=  $totalWithVat;
        $purchaseInvoice->vat_percentage = $purchaseInvoice->vat_amount/$purchaseInvoice->price_with_vat *100;

      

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
            return back()->withErrors(['error_msg' => 'You Can not Delete Saved Invoice']);

        }
        $invoiceItem->maintenanceInvoice->total_amount -= $invoiceItem->total_price;
        $invoiceItem->maintenanceInvoice->discount -= $invoiceItem->discount ;
        $invoiceItem->maintenanceInvoice->price_discount -= $invoiceItem->price_discount ;
        $invoiceItem->maintenanceInvoice->vat_amount -= $invoiceItem->vat_amount ;
        $invoiceItem->maintenanceInvoice->vat_percentage -= $invoiceItem->vat_percentage ;
        $invoiceItem->maintenanceInvoice->price_with_taxes -= $invoiceItem->price_with_taxes;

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

    public function getByStorage(Request $request)
    {
        $shelves = MaintenanceShelve::where('maintenance_storage_id', $request->storage)->get();
        return response()->json($shelves);
    }

   
    
}
