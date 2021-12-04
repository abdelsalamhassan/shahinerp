<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
