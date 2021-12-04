<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Currency;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\Invoice;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "الفواتير";
        $companies = Auth::user()->companies;
        $invoices = Invoice::whereHas('customer.customer_type.company', function (Builder $query) {
            $query->where('invoice_user', Auth::id());
        })->with(['customer.customer_type.company'])->get();
        return view('einvoice::invoices.invoices', compact('pageTitle','companies','invoices'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_id'            => 'required|integer|exists:companies,id',
            'customer_id'           => 'required|integer|exists:customers,id',
            'salesman_id'           => 'nullable|integer|exists:salesmen,id',
            'alpha_serial_number'   => 'required|max:190',
            'issue_date'            => 'required|date',
            'supply_date'           => 'required|date'
        ]);

        $invoice = new Invoice([
            'company_id'            => $request->company_id,
            'customer_id'           => $request->customer_id,
            'salesman_id'           => $request->salesman_id,
            'alpha_serial_number'   => $request->alpha_serial_number,
            'issue_date'            => $request->issue_date,
            'supply_date'           => $request->supply_date,
            'created_by'            => auth()->user()->id,
        ]);
        $company                = Company::select(['invoice_serial_start'])->withCount('invoices')->findOrFail($request->company_id);
        $invoice->unique_id     = Str::uuid();
        $invoice->serial_number = $company->invoice_serial_start + $company->invoices_count;
        $invoice->is_simplified = Customer::findOrFail($request->customer_id)->is_individual;


        if($invoice->save()){
            return redirect(url('/einvoice/Invoices/'.$invoice->id))->with('success_msg','تمت عملية إنشاء الفاتورة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Invoice $invoice)
    {
        $pageTitle = "تفاصيل الفاتورة";
        $invoice->load('customer.customer_type.company.services','invoice_items.service','invoice_items.amountCurrency','invoice_items.vatCurrency','notices');
//        dd($invoice);
        $services = $invoice->company->services;
        $currencies = Currency::all();
        return view('einvoice::invoices.show',compact('invoice','services','currencies','pageTitle'));
    }

    public function addInvoiceItem(Request $request,Invoice $invoice){

//        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
//            abort(403);
//        }
        $request->validate([
            'service_id'                => 'required|integer|exists:services,id',
            'service_description'       => 'required|stirng|max:190',
            'quantity'                  => 'required|numeric|min:0.0001',
            'unit_price'                => 'required|numeric|min:0.0001',
            'total_amount'              => 'required|numeric|min:0.0001',
            'total_discount'            => 'required|numeric|min:0.0001',
            'total_amount_no_vat'       => 'required|numeric|min:0.0001',
            'amount_currency_id'        => 'required|integer|exists:currencies,id',
            'vat_percentage'            => 'required|numeric|min:0',
            'vat_amount'                => 'required|numeric|min:0',
            'vat_currency_id'           => 'required|integer|exists:currencies,id',
            'currency_rate'             => 'required|numeric|min:0.0001',
            'total_amount_with_vat'     => 'required|numeric|min:0.0001'
        ]);

        $is_vat_default_curr = Currency::where([
            'id'        =>$request->vat_currency_id,
            'is_default'=>true
        ])->get();
        if(count($is_vat_default_curr) !== 1){
            return back()->withErrors(['error_msg'=>'يجب أن تكون العملة المستخدمة للضريبة هى عملة البلد'])->withInput($request->input());
        }
        $total_amount              = floatval($request->quantity * $request->unit_price);
        $total_amount_no_vat       = floatval($total_amount - $request->discount);
        $vat_amount_in_orig_curr   = floatval($total_amount_no_vat * $request->vatPercent / 100.00);
        $vat_amount_in_vat_curr    = floatval($total_amount_no_vat * $request->vatPercent / 100.00 * $request->currencyRate);
        $total_amount_with_vat     = floatval($total_amount_no_vat + $vat_amount_in_orig_curr);

        if(
            $total_amount           != $request->total_amount ||
            $total_amount_no_vat    != $request->total_amount_no_vat ||
            $vat_amount_in_vat_curr != $request->vat_amount ||
            $total_amount_with_vat  != $request->total_amount_with_vat
        ){
            return back()->withErrors(['error_msg'=>'خطأ فى حساب قيم العنصر'])->withInput($request->input());
        }

        $item = new InvoiceItem([
            'invoice_id'            => $invoice->id,
            'service_id'            => $request->service_id,
            'service_description'   => $request->service_description,
            'quantity'              => $request->quantity,
            'unit_price'            => $request->unit_price,
            'total_amount'          => $request->total_amount,
            'total_discount'        => $request->total_discount,
            'total_amount_no_vat'   => $request->total_amount_no_vat,
            'amount_currency_id'    => $request->amount_currency_id,
            'vat_percentage'        => $request->vat_percentage,
            'vat_amount'            => $request->vat_amount,
            'vat_currency_id'       => $request->vat_currency_id,
            'currency_rate'         => $request->currency_rate,
            'total_amount_with_vat' => $request->total_amount_with_vat,
            'created_by'            => Auth::user()->id
        ]);
        $invoice->total_amount          += $request->total_amount,
		$invoice->total_discount        += $request->total_discount,
		$invoice->total_amount_no_vat   += $request->total_amount_no_vat,
		$invoice->amount_currency_id    = $request->amount_currency_id,
//		$invoice->vat_percentage        += $request->vat_percentage,
		$invoice->vat_amount            += $request->vat_amount,
		$invoice->vat_currency_id       = $request->vat_currency_id,
		$invoice->currency_rate         = $request->currency_rate,
		$invoice->total_amount_with_vat += $request->total_amount_with_vat,

//        $invoice->total_amount_without_vat  =  $invoice->total_amount_without_vat + round($request->quantity*$request->unit_price_without_vat,4);
//        $invoice->total_amount              =  $invoice->total_amount + round($request->quantity*round($request->unit_price_without_vat + round($request->unit_price_without_vat*$request->vat_percentage/100.00,4),4),4);
//        $invoice->vat_amount                =  $invoice->total_amount - $invoice->total_amount_without_vat;
//        $invoice->vat_percentage            =  ($invoice->total_amount_without_vat > 0 )?round($invoice->vat_amount / $invoice->total_amount_without_vat * 100.00,4):0;

        try{
            DB::beginTransaction();
            $item->save();
            $invoice->save();
            DB::commit();

            return back()->with('success_msg','تمت عملية إضافة الصنف بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الصنف'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('einvoice::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
