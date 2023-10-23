<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceServices;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Entities\MaintenanceSupplier;
use Modules\Management\Entities\Tax;
use Modules\Maintenance\Entities\MaintenanceInvoiceTax;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Yajra\DataTables\DataTables;

class MaintenanceInvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read') && !Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.invoices');
        $purchaseInvoices = MaintenanceInvoice::with(['supplier', 'user'])->select('maintenance_invoices.*');
        $suppliers = MaintenanceSupplier::all();
        $taxes = Tax::get()->groupBy('tax_type');
        if($request->ajax()){
            return DataTables::of($purchaseInvoices)
                ->filterColumn('supplier.supplier_name', function($query, $keyword) {
                    $query->whereHas('supplier',function($q)use($keyword){
                        if(app()->getLocale() == 'en'){
                            $q->where('supplier_name_en','like',"%{$keyword}%");
                        }else{
                            $q->where('supplier_name_ar','like',"%{$keyword}%");
                        }
                    });
                })
                ->orderColumn('supplier.supplier_name', function ($query, $order) {
                    $query->orderBy('maintenance_suppliers.supplier_name_'.app()->getLocale(),$order);
                })
                ->orderColumn('is_saved', function ($query, $order) {
                    if($order=='asc') {
                        $query->orderBy('is_saved',$order)->orderBy('is_finance_approved',$order);
                    }else{
                        $query->orderBy('is_finance_approved',$order)->orderBy('is_saved',$order);
                    }
                })


                ->addColumn('options', function ($invoice) {
                    $options = '
                    <a href="' . url('maintenance/Invoices/' . $invoice->id) . '" target="_blank">
                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-folder-open"></i>
                        </button>
                    </a>
                    <a href="' . url('maintenance/Invoices/' . $invoice->id . '/download') . '">
                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                            <i class="fa fa-download"></i>
                        </button>
                    </a>';

                    if (!$invoice->is_saved && count($invoice->entryItems) == 0 && count($invoice->services) == 0) {
                        $options .= '
                        <a href="' . url('maintenance/Invoices/' . $invoice->id . '/edit') . '" class="edit_invoice_btn">
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                <i class="fa fa-pencil"></i>
                            </button>
                        </a>';
                    }

                    if (!$invoice->is_finance_approved && !$invoice->is_accounting_approved) {
                        $options .= '
                        <form class="inline-block frm_del_vClassification" method="post"
                            action="' . url('maintenance/Invoices/' . $invoice->id) . '">
                            ' . csrf_field() . '
                            ' . method_field('delete') . '
                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                    }

                    return $options;
                })
                ->editColumn('is_saved', function ($invoice) {
                    if (!$invoice->is_saved ) {
                        return "<span class='label label-default font-15 bold'>" . __('vms::vehicle.under_construction') . "</span>";
                    } elseif ( $invoice->is_finance_approved === null) {
                        return "<span class='label label-primary font-15 bold'>" . __('vms::vehicle.inv_wait_fin_mng') . "</span>";
                    } elseif (!$invoice->is_finance_approved  ) {
                        return "<span class='label label-danger font-15 bold'>" . __('vms::vehicle.inv_fin_mng_rej') . "</span>";
                    } elseif ($invoice->is_finance_approved) {
                        return "<span class='label label-success font-15 bold'>" . __('vms::vehicle.inv_fin_mng_aprv') . "</span>";
                    }
                })
                ->rawColumns(['options', 'is_saved'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('maintenance::invoice.index', compact(['pageTitle', 'purchaseInvoices', 'suppliers','taxes']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    /*public function create()
    {
        return view('maintenance::create');
    }*/

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'invoice_number' => [
                'required',
                'string',
                //Handling Invoice Existanse
                function ($attribute, $value, $fail) use ($request) {
                    if (count( MaintenanceInvoice::where(['invoice_number' => $request->invoice_number,'supplier_id' => $request->supplier_id])->get())) {
                        $fail('Dublicated Entry , This Invoice Had Been Created && تمت إضافة هذة الفاتورة مسبقا');
                    }
                },

            ],
            'invoice_date' => 'required|date|before:tomorrow',
            'supplier_id' => 'required|integer|exists:maintenance_suppliers,id',
            'invoice_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'invoice_notes' => 'string|nullable',
            'tax'=>['required_if:taxed,1',
            'array',
             //Handling Taxes Select
             function ($attribute, $value, $fail) use ($request) {
                if (array_intersect($value,Tax::pluck('id')->toArray()) != $value) {
                    $fail('Taxes Not Found Refresh And Choose Correctly');
                }
            },
            ],
            'discount'=>'required_if:discounted,1',
            'taxed'=>'sometimes|integer',
            'discounted'=>'sometimes|integer',
        ]);



        $filePath = $request->file('invoice_attachment')->store('public/maintenance_invoices');
        if ($filePath) {
            try {
                DB::beginTransaction();
                    $purchaseInvoice = new MaintenanceInvoice([
                        'invoice_number' => $request->invoice_number,
                        'invoice_date' => $request->invoice_date,
                        'supplier_id' => $request->supplier_id,
                        'invoice_attachment' => $filePath,
                        'invoice_notes' => $request->invoice_notes,
                        'added_by' => Auth::user()->id,
                        'is_vated' => $request->taxed ,
                        'is_discounted' => $request->discounted ,
                        'discount' => $request->discount ,
                    ]);

                    $purchaseInvoice->save();
                    $purchaseInvoice->invoiceTaxes()->attach($request->tax);

                DB::commit();

                return redirect(url('/maintenance/Invoices/'.$purchaseInvoice->id))->with('success_msg', 'تمت عملية إضافة الفاتورة بنجاح');
            } catch (Exception $e) {
                DB::rollBack();

                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.Contents of the purchase invoice');
        $storeItems = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $requests = MaintenancePurchaseRequest::where('is_closed',null)->where('is_approved', '1')->latest()->get();
        $services = MaintenanceServices::all();
        $machines = MaintenanceMachine::all();
        $taxes = Tax::get()->groupBy('tax_type');
        $storages = Auth()->user()->storeUsers;
        $purchaseInvoice->load([
            'entryItems.item.itemPrimaryUnit',
            'entryItems.item.itemSecondaryUnit',
            'entryItems.PurchaseRequest',
//            'entryItems.PurchaseRequest.services',
           'services.PurchaseRequest',
           'services.service',
        ]);
//        dd($purchaseInvoice->services , $purchaseInvoice->entryItems);

        return view('maintenance::invoice.show', compact(['pageTitle','services','machines', 'purchaseInvoice', 'storeItems', 'requests','storages','taxes']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Update')) {
            abort(403);
        }else if((count($purchaseInvoice->entryItems) && $purchaseInvoice->is_vated) ){
            return back()->withErrors(['error_msg' => 'You Can Not Edit  Vated Or Discounted Invoice']);
        }

        if (!$purchaseInvoice->is_saved) {
            $pageTitle = 'تعديل بيانات فاتورة مشتريات';
            $suppliers = MaintenanceSupplier::all();
            $taxes = Tax::get()->groupBy('tax_type');


            return view('maintenance::invoice.edit', compact(['pageTitle', 'purchaseInvoice', 'suppliers','taxes']));
        } else {
            return back()->withErrors(['error_msg' => 'You Can not Edit or update Saved Invoice']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Update')) {
            abort(403);
        }else if((count($purchaseInvoice->entryItems) && $purchaseInvoice->is_vated)  ){
            return back()->withErrors(['error_msg' => 'You Can Not Edit  Vated  Invoice']);
        }else if($purchaseInvoice->is_saved){
            return back()->withErrors(['error_msg' => 'You Can Not update Saved Invoice']);
        }

        $request->validate([
            'invoice_number' => [
                'required',
                'string',
                //Handling Invoice Existanse
                function ($attribute, $value, $fail) use ($request,$purchaseInvoice) {
                    if (count( MaintenanceInvoice::where(['invoice_number' => $request->invoice_number,'supplier_id' => $request->supplier_id,])->where('id', '!=', $purchaseInvoice->id)->get())) {
                        $fail('Dublicated Entry , This Invoice Had Been Created && تمت إضافة هذة الفاتورة مسبقا');
                    }
                },

            ],
            'invoice_date' => 'required|date|before:tomorrow',
            'supplier_id' => 'required|integer|exists:maintenance_suppliers,id',
            'invoice_attachment' => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'invoice_notes' => 'string|nullable',
            'tax'=>['required_if:taxed,1',
            'array',
             //Handling Taxes Select
             function ($attribute, $value, $fail) use ($request) {
                if (array_intersect($value,Tax::pluck('id')->toArray()) != $value) {
                    $fail('Taxes Not Found Refresh And Choose Correctly');
                }
            },
            ],
            'discount'=>'required_if:discounted,1',
            'taxed'=>'sometimes|integer',
            'discounted'=>'sometimes|integer',
        ]);



        if ($request->hasFile('invoice_attachment')) {
            $filePath = $request->file('invoice_attachment')->store('public/maintenance_invoices');
            if ($filePath) {
                $purchaseInvoice->invoice_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
        try {
            DB::beginTransaction();

                    $purchaseInvoice->invoice_number = $request->invoice_number;
                    $purchaseInvoice->invoice_date = $request->invoice_date;
                    $purchaseInvoice->supplier_id = $request->supplier_id;
                    $purchaseInvoice->invoice_notes = $request->invoice_notes;
                    $purchaseInvoice->added_by = Auth::user()->id;
                    $purchaseInvoice->is_vated = $request->taxed ;
                    $purchaseInvoice->is_discounted = $request->discounted ;
                    $purchaseInvoice->discount = $request->discount ;
                    $purchaseInvoice->save();
                    $purchaseInvoice->invoiceTaxes()->sync($request->tax);

            DB::commit();
            return redirect(url('/maintenance/Invoices'))->with('success_msg', 'تمت عملية تعديل الفاتورة بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل الفاتورة']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Delete')) {
            abort(403);
        }
        if (!$purchaseInvoice->is_accounting_approved || !$purchaseInvoice->is_finance_approved) {
            try {
                DB::beginTransaction();
                foreach ($purchaseInvoice->entryItems as $entry) {
                    $entry->delete();
                }
                foreach ($purchaseInvoice->services as $service) {
                    $service->delete();
                }
                $purchaseInvoice->delete();
                DB::commit();

                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } catch (Exception $e) {
                DB::rollBack();

                return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'You Can Not Delete or update Approved Invoice']);
        }
    }

    public function downloadInvoiceAttachment(MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read')) {
            abort(403);
        }

        return Storage::download($purchaseInvoice->invoice_attachment);
    }

    public function savePurchaseInvoice(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
//         dd("Save Vat && Discount First",$request->all());
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'invoice_notes' => 'string|nullable',
        ]);
        if ( ( count($purchaseInvoice->entryItems) < 1 ) && ( count($purchaseInvoice->services) < 1 ) ) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف للفاتورة']);
        }
        if (Auth::user()->id == $purchaseInvoice->user->id) {
            if ($purchaseInvoice->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ الفاتورة مسبقا']);
            }
            try {
                DB::beginTransaction();

                $purchaseInvoice->load(['entryItems','invoiceTaxes','services']);
                $entries = $purchaseInvoice->entryItems;
                $services = $purchaseInvoice->services;
                if($purchaseInvoice->discount > 0 ){
                    //// In case Invoice Have total Discount Distribute it on all entries,Calculate finally when we Save Invoice
                    $this->calculate($entries,$services,$purchaseInvoice,'saving');
                }
                $purchaseInvoice->is_saved = true;
                $purchaseInvoice->is_finance_approved = null;
                $purchaseInvoice->saved_by = Auth::user()->id;
                $purchaseInvoice->saved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->invoice_notes = $request->invoice_notes;
                $purchaseInvoice->save();
                DB::commit();

                return redirect(url('/maintenance/Invoices/'))->with('success_msg', 'تمت عملية حفظ الفاتورة بنجاح');
            } catch (Exception $e) {
                DB::rollBack();

                return redirect(url('/maintenance/Invoices/'))->withErrors(['error_msg' => 'فشلت عملية حفظ الفاتورة']);
            }

        } else {
            return back()->withErrors(['error_msg' => 'الفاتورة غير خاصة بك']);
        }
    }

    public function approveMaintenanceInvoice(Request $request, MaintenanceInvoice $purchaseInvoice)
    {

        if(!(
                 $purchaseInvoice->is_saved && (
                 ((!$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Maintenance Invoice Finance Approval', 'Update'))
             )
             )
         ) {
            abort(403);
        }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);

        try {
            DB::beginTransaction();
            if ((!$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Maintenance Invoice Finance Approval', 'Update'))
            {
                //Load Maintenace Entries
                $entries = $purchaseInvoice->load(['entryItems','invoiceTaxes'])->entryItems;
                $services = $purchaseInvoice->load(['services','invoiceTaxes'])->services;

                //Insert Approval Status
                $purchaseInvoice->is_finance_approved = $request->is_approved;
                $purchaseInvoice->finance_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->finance_approved_by = Auth::user()->id;

                /// Make Item Transaction If Approval == True
                if ($request->is_approved) {
                    foreach ($entries as $entry) {

                        $entry->is_approved = $request->is_approved;
                        $entry->available_primary_quantity = $entry->primary_unit_quantity;
                        $entry->available_secondary_quantity = $entry->secondary_unit_quantity;
                        $entry->save();
                    }
                    foreach ($services as $service) {

                        $service->s_is_approved = $request->is_approved;
                        $service->s_available_quantity = $service->s_unit_quantity;
                        $service->save();
                    }

                }else{

                /// Make Calculation Only on entry it self not total Invoice
                    $purchaseInvoice->is_saved = false;
                    $this->calculate($entries,$services,$purchaseInvoice,'reCalcualte');

                }
                $purchaseInvoice->save();
            }
            DB::commit();

            return redirect(url('/maintenance/Invoices/'))->with('success_msg', 'تم تعديل حالة الموافقة على فاتورة الشراء');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect(url('/maintenance/Invoices/'))->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة فاتورة الشراء'])->withInput($request->input());
        }
    }

    public function printInvoice(MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoices', 'Read')) {
            abort(403);
        }
        $pageTitle = 'طباعة فاتوره ';
        $reportTitle_en = 'Invoice Report';
        $reportTitle = ' طباعة فاتوره ';
        $purchaseInvoice->load([
            'entryItems.item.itemPrimaryUnit',
            'entryItems.item.itemSecondaryUnit',
            'entryItems.PurchaseRequest',
            'services.PurchaseRequest',
            'services'
        ]);

        return view('maintenance::invoice.print', compact('pageTitle','reportTitle_en','reportTitle','purchaseInvoice'));
    }

    private function calculate($entries,$services,$purchaseInvoice,$case)
    {
        $invoiceTax = $purchaseInvoice->invoiceTaxes;
        foreach($entries as $entry){
            $entry->load(['entryTaxes']);
            $entryTax = $entry->entryTaxes;
            $taxes = $entryTax ?  $invoiceTax->merge($entryTax)->groupBy('tax_type') : $invoiceTax->groupBy('tax_type');

            //////////////////////////// Taxes Calculations //////////////////////////////////////////
            $percentageTaxes = @$taxes['Percentage'] ? $taxes['Percentage']->sum('tax') : 0 ;
            $fixedTaxes= @$taxes['Fixed'] ? $taxes['Fixed']->sum('tax') : 0 ;

            switch ($case) {
                case 'saving':
                    //Separate Discount Via Entry Total Price Percentage
                    $entry->invoice_discount = $purchaseInvoice->discount * ($entry->total_price/$purchaseInvoice->total_amount);
                    break;

                case 'reCalcualte':

                    //Set Discount Via Entry To Zero
                    $entry->invoice_discount = 0;
                    break;
            }

            ////  Calculate VAT And Discount For one Entry which in normal type  ////
            $entry->price_discount = $entry->total_price > ($entry->discount + $entry->invoice_discount) ? $entry->total_price - ($entry->discount + $entry->invoice_discount) : 0;

            ///  Caculate Amont Of Percentage Vat  ///
            $vatPercentageAmount =  $entry->price_discount * $percentageTaxes / 100 ;

            ///  Caculate Cost Of All Vat  ///
            $vatTotalAmount = $vatPercentageAmount + $fixedTaxes ;

            ///  Caculate Percentage Of All Vat  ///
            $vatTotalPercentage = $entry->price_discount ?  $vatTotalAmount/$entry->price_discount*100 : 0  ;

            // Caculate Total Price With Vat //
            $totalWithVat = $vatTotalAmount + $entry->price_discount ;

            $entry->vat_amount = $vatTotalAmount;
            $entry->vat_percentage = $vatTotalPercentage;
            $entry->price_with_taxes =  $totalWithVat;
            $entry->save();
        }



        foreach($services as $service){


            $service->load(['serviceTaxes']);
            $serviceTax = $service->serviceTaxes;
            $taxes = $serviceTax ?  $invoiceTax->merge($serviceTax)->groupBy('tax_type') : $invoiceTax->groupBy('tax_type');

            //////////////////////////// Taxes Calculations //////////////////////////////////////////
            $percentageTaxes = @$taxes['Percentage'] ? $taxes['Percentage']->sum('tax') : 0 ;
            $fixedTaxes= @$taxes['Fixed'] ? $taxes['Fixed']->sum('tax') : 0 ;

            switch ($case) {
                case 'saving':
                    //Separate Discount Via Entry Total Price Percentage
                    // Invoice have total 5000, discount 1500 $serves 1000 $items 4000
                    $service->s_invoice_discount = $purchaseInvoice->discount * ($service->s_total_price/$purchaseInvoice->total_amount);
                    break;
                case 'reCalcualte':
                    //Set Discount Via Entry To Zero
                    $service->s_invoice_discount = 0;
                    break;
            }



            ////  Calculate VAT And Discount For one Entry which in normal type  ////
            $service->s_total_with_discount = $service->s_total_price > ($service->s_discount + $service->s_invoice_discount) ? $service->s_total_price - ($service->s_discount + $service->s_invoice_discount) : 0;
            ///  Caculate Amont Of Percentage Vat  ///
            $vatPercentageAmount =  $service->s_total_with_discount * $percentageTaxes / 100 ;

            ///  Caculate Cost Of All Vat  ///
            $vatTotalAmount = $vatPercentageAmount + $fixedTaxes ;

            ///  Caculate Percentage Of All Vat  ///
            $vatTotalPercentage = $service->s_total_with_discount ?  $vatTotalAmount/$service->s_total_with_discount*100 : 0  ;

            // Caculate Total Price With Vat //
            $totalWithVat = $vatTotalAmount + $service->s_total_with_discount ;

            $service->s_vat_price = $vatTotalAmount;
            $service->vat_percentage = $vatTotalPercentage;
            $service->s_vat_total_price =  $totalWithVat;
            $service->save();
        }
        /////  recalculate Invoice Price After Deduction  ////
        $purchaseInvoice->total_amount =  $entries->sum('total_price') + $services->sum('s_total_price');
        $purchaseInvoice->price_with_vat =  $entries->sum('price_with_taxes') + $services->sum('s_vat_total_price');
//        $purchaseInvoice->discount = $entries->sum('discount') +$services->sum('s_discount') ;

        $purchaseInvoice->entries_discount =  $entries->sum('discount') + $services->sum('s_discount'); // entries and service discount
        $purchaseInvoice->price_discount =  $entries->sum('price_discount') + $services->sum('s_total_with_discount') ;
        $purchaseInvoice->vat_amount =  $entries->sum('vat_amount') + $services->sum('s_vat_price');
        $purchaseInvoice->vat_percentage =$purchaseInvoice->price_discount > 0 ?  $purchaseInvoice->vat_amount / $purchaseInvoice->price_discount * 100 : 0 ;
        $purchaseInvoice->save();

//        dd($purchaseInvoice->price_discount ,  $entries->sum('price_discount') , $services->sum('s_total_with_discount') );
//        dd($entries->sum('discount') +$services->sum('s_discount')  + $purchaseInvoice->discount);
//        dd(  $purchaseInvoice->price_discount , $entries->sum('price_discount') , $services->sum('s_total_with_discount')  );

    }



}
