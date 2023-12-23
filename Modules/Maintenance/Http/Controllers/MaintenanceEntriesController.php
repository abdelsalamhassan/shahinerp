<?php

namespace Modules\Maintenance\Http\Controllers;

use App\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceIssue;
use Modules\Management\Entities\Tax;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceServices;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Http\Requests\CreateInvoiceItemRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;
use Yajra\DataTables\Facades\DataTables;

class MaintenanceEntriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ((!Auth::user()->hasPermission('Maintenance Store Entries', 'Read') && (!$request->ajax())) ) {
            abort(403);
        }
        $pageTitle = 'Maintenance Entries';

        $maintenance_requests = MaintenanceRequest::with(['machine'])->get();
        $employees = Employee::where(['current_state' => 1, 'emp_on_job' => true,])->orderBy('employee_number', 'ASC')->get();
        $services = MaintenanceServices::all();
        $entries = MaintenanceEntry::whereHas(
            'MaintenanceInvoice', function ($query) {
            $query->where('is_finance_approved', 1);
        }
        )->with(['item', 'PurchaseRequest', 'MaintenanceInvoice','storage','user'])->where(function ($q) use($request){
            if ( $request->issue){
                return $q->where('available_secondary_quantity' ,'>' , 0);
            }
        })->select('maintenance_entries.*');
        if ($request->ajax()) {
            return DataTables::of($entries)
                ->editColumn('item.item_name_en',function ($entry){
                    return $entry->item->item_name_ar." / ".$entry->item->item_name_en;
                })
                ->editColumn('available_secondary_quantity', function ($entry){
                    return $entry->available_secondary_quantity." ".$entry->item->itemSecondaryUnit->unit_name_ar."/".$entry->item->itemSecondaryUnit->unit_name_en;
                })
                ->editColumn('secondary_unit_quantity', function ($entry){
                    return $entry->secondary_unit_quantity." ".$entry->item->itemSecondaryUnit->unit_name_ar."/".$entry->item->itemSecondaryUnit->unit_name_en;
                })
                ->editColumn('storage.storage_name_en',function ($entry){
                    return $entry->storage->storage_name_en ."/". $entry->shelve->shelve_name_en;
                })
                ->addColumn('tbl_options', function ($entry) use ($maintenance_requests,$request) {
                    $options = '';
                    if (count($entry->issues) || count($entry->allocations)) {
                        $options .= '
                        <form class="inline-block frm_del_vClassification " method="post"
                              action="' . url('/maintenance') . '/entries/details/' . $entry->id . '" >'
                            . csrf_field()
                            . method_field('post') . '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                <i class="fa-spin fa fa-info-circle "></i>
                            </button>
                        </form>';
                    }

                    if ($entry->available_secondary_quantity > 0.01 && $entry->entry_code) {
                        $options .= '
                        <form onsubmit="return false" class="inline-block">
                            <input type="hidden" class="entry_id" value="'. $entry->id.'">
                            <input type="hidden" class="entry_code" value="'.$entry->item->item_description.'">
                            <input type="hidden" class="code" value="'.$entry->code.'">
                            <input type="hidden" class="code" value="'.$entry->item->alpha_code.'">
                            <button class="btn btn-warning btn-icon-anim btn-square btn-xsm print" >
                                <i class="glyphicon glyphicon-barcode"></i>
                            </button>
                        </form>';
                    }

                    if ($entry->available_secondary_quantity > 0.01 && count($maintenance_requests)) {
                        $options .= '
                        <form onsubmit="return false" class="inline-block">
                            <input type="hidden" class="entry_allocated"
                                   value="'.$entry->id .'">
                            <input type="hidden" class="allocated_qty"
                                   value="'.$entry->available_secondary_quantity.'">
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm btn_allocate">
                                <i class="fa fa-lock"></i>
                            </button>
                        </form>';
                    }

                    if ($entry->available_secondary_quantity && $request->issue) {
                        $options .= '<form onsubmit="return false" class="inline-block">
                            <input type="hidden" class="hid_entry_id"
                                   value="'.$entry->id.'">
                            <input type="hidden" class="hid_free_qty"
                                   value="'.$entry->available_secondary_quantity.'">
                            <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                <i class="fa fa-minus"></i>
                            </button>
                        </form>';
                    }

                    $options .= '<a href="' . url('/maintenance') . '/Invoices/' . $entry->MaintenanceInvoice->id . '/download" target="_blank">
                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-download"></i>
                        </button>
                    </a>';

                    return $options;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('maintenance::entries.index', compact('pageTitle', 'entries', 'maintenance_requests', 'services','employees'));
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
        if (!Auth::user()->hasPermission('Maintenance Store Entries', 'Update')) {
            abort(403);
        }
        // if (!Auth::user()->hasPermission('Maintenance Store Entries Details', 'Read')) {
        //     abort(403);
        // }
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


    public function getByStorage(Request $request)
    {
        $shelves = MaintenanceShelve::where('maintenance_storage_id', $request->storage)->get();
        return response()->json($shelves);
    }



}
