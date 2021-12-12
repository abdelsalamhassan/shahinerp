<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Currency;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Entities\InvoiceItem;
use Modules\Einvoice\Entities\Notice;
use Modules\Einvoice\Entities\NoticeItem;
use Mpdf\Mpdf;
use NumberToWords\NumberToWords;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices ', 'Read') && !Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }

        $pageTitle = "الفواتير";
        $companies = Auth::user()->invoicedCompanies;
        $invoices = Invoice::whereHas('customer.customerType.company', function (Builder $query) {
            $query->whereHas('invoicers', function (Builder $filter) {
                $filter->where('invoicer_id', Auth::id());
            });
            $query->orWhereHas('supervisors', function (Builder $filter) {
                $filter->where('supervisor_id', Auth::id());
            });
        })->with(['customer.customerType.company'])->get();
        return view('einvoice::invoices.invoices', compact('pageTitle', 'companies', 'invoices'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'company_id' => 'required|integer|exists:companies,id',
            'customer_id' => 'required|integer|exists:customers,id',
            'salesman_id' => 'nullable|integer|exists:salesmen,id',
            'salesman2_id' => 'nullable|integer|exists:salesmen,id',
            'alpha_serial_number' => 'required|max:190',
            'po_number' => 'nullable|string|max:190',
            'fabrication_number' => 'nullable|string|max:190',
            'issue_date' => 'required|date',
            'supply_date' => 'required|date',
        ]);

        $invoice = new Invoice([
            'company_id' => $request->company_id,
            'customer_id' => $request->customer_id,
            'salesman_id' => $request->salesman_id,
            'salesman2_id' => $request->salesman2_id,
            'alpha_serial_number' => $request->alpha_serial_number,
            'po_number' => $request->po_number,
            'fabrication_number' => $request->fabrication_number,
            'issue_date' => $request->issue_date,
            'supply_date' => $request->supply_date,
            'created_by' => auth()->user()->id,
        ]);
        $company = Company::select(['invoice_serial_start'])->withCount('invoices')->findOrFail($request->company_id);
        $invoice->unique_id = Str::uuid();
        $invoice->serial_number = $company->invoice_serial_start + $company->invoices_count;
        $invoice->is_simplified = Customer::findOrFail($request->customer_id)->is_individual;

        if ($invoice->save()) {
            return redirect(url('/einvoice/Invoices/' . $invoice->id))->with('success_msg', 'تمت عملية إنشاء الفاتورة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices ', 'Read')) {
            abort(403);
        }

        $pageTitle = "تفاصيل الفاتورة";
        $invoice->load('customer.customerType.company.services', 'invoiceItems.service', 'invoiceItems.amountCurrency', 'invoiceItems.vatCurrency', 'notices');
      //        dd($invoice);
        $services = $invoice->company->services;
        $currencies = Currency::all();

        // create the number to words "manager" class
        $numberToWords = new NumberToWords();
        $currencyTransformer = $numberToWords->getCurrencyTransformer('ar');
        $amount_in_wrods = $invoice->total_amount_with_vat > 0 ? 'فقط ' . $currencyTransformer->toWords($invoice->total_amount_with_vat * 100, $invoice->amountCurrency->code_en) . ' لا غير' : '';
        return view('einvoice::invoices.show', compact('invoice', 'services', 'currencies', 'pageTitle', 'amount_in_wrods'));
    }

    public function addInvoiceItem(Request $request, Invoice $invoice)
    {

        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'service_description' => 'required|string|max:190',
            'quantity' => 'required|numeric|min:0.0001',
            'unit_price' => 'required|numeric|min:0.0001',
            'total_amount' => 'required|numeric|min:0.0001',
            'total_discount' => 'required|numeric|min:0',
            'total_amount_no_vat' => 'required|numeric|min:0.0001',
            'amount_currency_id' => 'required|integer|exists:currencies,id',
            'vat_percentage' => 'required|numeric|min:0',
            'vat_amount' => 'required|numeric|min:0',
            'vat_currency_id' => 'required|integer|exists:currencies,id',
            'currency_rate' => 'required|numeric|min:0.0001',
            'total_amount_with_vat' => 'required|numeric|min:0.0001',
        ]);

        if ($invoice->saved_by) {
            return back()->withErrors(['error_msg' => 'لايمكن إضافة أصناف للفاتورة المحفوظة'])->withInput($request->input());
        }

        if ($invoice->issue_date != date('Y-m-d')) {
            return back()->withErrors(['error_msg' => 'لايمكن إضافة أصناف للفاتورة بتاريخ أخر'])->withInput($request->input());
        }

        $is_vat_default_curr = Currency::where([
            'id' => $request->vat_currency_id,
            'is_default' => true,
        ])->get();
        if (count($is_vat_default_curr) !== 1) {
            return back()->withErrors(['error_msg' => 'يجب أن تكون العملة المستخدمة للضريبة هى عملة البلد'])->withInput($request->input());
        }

        $differentCurrencyItems = $invoice->invoiceItems()->where('amount_currency_id', '!=', $request->amount_currency_id)->get();
        if (count($differentCurrencyItems) > 0) {
            return back()->withErrors(['error_msg' => 'لايمكن إضافة أصناف للفاتورة بعملات مختلفة'])->withInput($request->input());
        }

        $total_amount = floatval(round($request->quantity * $request->unit_price, 4));
        $total_amount_no_vat = floatval(round($total_amount - $request->total_discount, 4));
        $vat_amount_in_orig_curr = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00, 4));
        $vat_amount_in_vat_curr = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00 * $request->currency_rate, 4));
        $total_amount_with_vat = floatval(round($total_amount_no_vat + $vat_amount_in_orig_curr, 4));

        if (
            $total_amount != $request->total_amount ||
            $total_amount_no_vat != $request->total_amount_no_vat ||
            $vat_amount_in_vat_curr != $request->vat_amount ||
            $total_amount_with_vat != $request->total_amount_with_vat
        ) {
            return back()->withErrors(['error_msg' => 'خطأ فى حساب قيم العنصر'])->withInput($request->input());
        }

        $item = new InvoiceItem([
            'invoice_id' => $invoice->id,
            'service_id' => $request->service_id,
            'service_description' => $request->service_description,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_amount' => $request->total_amount,
            'total_discount' => $request->total_discount,
            'total_amount_no_vat' => $request->total_amount_no_vat,
            'amount_currency_id' => $request->amount_currency_id,
            'vat_percentage' => $request->vat_percentage,
            'vat_amount' => $request->vat_amount,
            'vat_currency_id' => $request->vat_currency_id,
            'currency_rate' => $request->currency_rate,
            'total_amount_with_vat' => $request->total_amount_with_vat,
            'created_by' => Auth::user()->id,
        ]);
        $invoice->total_amount += $request->total_amount;
        $invoice->total_discount += $request->total_discount;
        $invoice->total_amount_no_vat += $request->total_amount_no_vat;
        $invoice->amount_currency_id = $request->amount_currency_id;
        //        $invoice->vat_percentage        += $request->vat_percentage;
        $invoice->vat_amount += $request->vat_amount;
        $invoice->vat_currency_id = $request->vat_currency_id;
        $invoice->currency_rate = $request->currency_rate;
        $invoice->total_amount_with_vat += $request->total_amount_with_vat;

        try {
            DB::beginTransaction();
            $invoice->invoiceItems()->save($item);
            $invoice->save();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية إضافة العنصر بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة العنصر'])->withInput($request->input());
        }
    }

    public function saveInvoice(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notes' => 'string|nullable',
            'amount_in_words' => 'string|required',
        ]);

        if ($invoice->saved_by) {
            return back()->withErrors(['error_msg' => 'تم حفظ الفاتورة مسبقا']);
        }

        if ($invoice->issue_date != date('Y-m-d')) {
            return back()->withErrors(['error_msg' => 'لايمكن حفظ الفاتورة بتاريخ أخر'])->withInput($request->input());
        }

        if (count($invoice->invoiceItems) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات للفاتورة']);
        }
        if (Auth::user()->id == $invoice->creator->id) {
            $invoice->saved_by = Auth::user()->id;
            $invoice->saved_at = date('Y-m-d H:i:s');
            $invoice->amount_in_words = $request->amount_in_words;
            $invoice->notes = $request->notes;

            if ($invoice->save()) {
                return back()->with('success_msg', 'تمت عملية حفظ الفاتورة بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ الفاتورة']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'الفاتورة غير خاصة بك']);
        }
    }

    public function printInvoice(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Read')) {
            abort(403);
        }
        $request->validate([
            'invoice_id' => 'required|integer|exists:invoices,id',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        $invoice->load([
            'customer.customerType.company',
            'customer.address',
            'company.address.city',
            'company.address.country',
            'customer.address.city',
            'customer.address.country',
            'salesman',
            'salesman2',
            'invoiceItems.service',
        ]);
        $qrString = 'Supplier Name /إسم المورد :
        ' . $invoice->company->name_ar . '
        ' . $invoice->company->name_en . '
        ====================================
        VAT No. / رقم تسجيل الضريبة :
            ' . $invoice->company->vat_no . '
        ====================================
        Issue Date / تاريخ الإصدار :
            ' . $invoice->saved_at . '
        ====================================
        VAT Amount / إجمالى الضريبة :
            ' . $invoice->vat_amount . '
        ====================================
        Total With VAT / الإجمالى مع الضريبة :
            ' . $invoice->total_amount_with_vat . '
        ====================================';
        if (!$invoice->saved_by) {
            return back()->withErrors(['error_msg' => 'يجب حفظ الفاتورة أولا']);
        }

        $html = View::make('einvoice::print.' . ($invoice->is_simplified ? 'simple_invoice' : 'invoice_vat'), compact('invoice', 'qrString'));
        $html = str_replace('<?xml version="1.0" encoding="UTF-8"?>', '', $html);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 8,
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => -5,
            'margin_bottom' => 0,
            'margin_header' => 0,
            'margin_footer' => 0,
            'autoLangToFont' => true,
            'autoArabic' => true,
            'default_font' => 'Arial',
            'font-family' => 'Arial',
            'orientation' => ($invoice->is_simplified ? 'P' : 'L'),
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
//        return view('einvoice::print.'.($invoice->is_simplified?'simple_invoice':'invoice_vat'),compact('invoice','qrString'));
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





    public function createNotice(Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'ٌRead')) {
            abort(403);
        }

        $pageTitle = 'Create New Notice';
        $notices = Notice::with('invoice', 'noticeItems', 'noticeItems.service', 'currency');
        return view('einvoice::invoices.addNotice', compact('pageTitle', 'invoice'));

    }
    public function storeNewNotice(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'invoice_id' => 'required|integer|exists:invoices,id',
            'serial_number' => 'required|max:190',
            'alpha_serial_number' => 'required|max:190',
        ]);

        $notice = new Notice([
            'invoice_id' => $invoice->id,
            'serial_number' => $request->serial_number,
            'alpha_serial_number' => $request->alpha_serial_number,
            'issue_date' => date('Y-m-d H:i:s'),
            'created_by' => auth()->user()->id,
        ]);

        if ($notice->save()) {
            return redirect(url('/einvoice/Invoices/' . $invoice->id . '/notice' . '/' . $notice->id))->with('success_msg', 'تمت عملية إنشاء الإشعار بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الإشعار']);
        }

    }
    public function notice(Invoice $invoice, Notice $notice)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices ', 'Read')) {
            abort(403);
        }
        $pageTitle = " الإشعارات";
        // $invoice->load('customer.customerType.company.services', 'invoiceItems.service', 'invoiceItems.amountCurrency', 'invoiceItems.vatCurrency', 'notices');
        $notice->load('currency', 'noticeItems', 'noticeItems.service', 'invoice');
        $services = $invoice->company->services;
        $currencies = Currency::all();

        // create the number to words "manager" class
        $numberToWords = new NumberToWords();
        $currencyTransformer = $numberToWords->getCurrencyTransformer('ar');
        $amount_in_wrods = $invoice->total_amount_with_vat > 0 ? 'فقط ' . $currencyTransformer->toWords($invoice->total_amount_with_vat * 100, $invoice->amountCurrency->code_en) . ' لا غير' : '';
        return view('einvoice::invoices.notice', compact('invoice', 'notice', 'services', 'currencies', 'pageTitle', 'amount_in_wrods'));

    }

    public function addInvoiceNotice(Request $request, Invoice $invoice, Notice $notice)
    {

        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'service_description' => 'required|string|max:190',
            'quantity' => 'required|numeric|min:0.0001',
            'unit_price' => 'required|numeric|min:0.0001',
            'total_amount' => 'required|numeric|min:0.0001',
            'total_discount' => 'required|numeric|min:0',
            'total_amount_no_vat' => 'required|numeric|min:0.0001',
            'amount_currency_id' => 'required|integer|exists:currencies,id',
            'vat_percentage' => 'required|numeric|min:0',
            'vat_amount' => 'required|numeric|min:0',
            'vat_currency_id' => 'required|integer|exists:currencies,id',
            'currency_rate' => 'required|numeric|min:0.0001',
            'total_amount_with_vat' => 'required|numeric|min:0.0001',
        ]);

        $is_vat_default_curr = Currency::where([
            'id' => $request->vat_currency_id,
            'is_default' => true,
        ])->get();

        if (count($is_vat_default_curr) !== 1) {
            return back()->withErrors(['error_msg' => 'يجب أن تكون العملة المستخدمة للضريبة هى عملة البلد'])->withInput($request->input());
        }

        $differentCurrencyItems = $invoice->notices()->where('amount_currency_id', '!=', $request->amount_currency_id)->get();
        if (count($differentCurrencyItems) > 0) {
            return back()->withErrors(['error_msg' => 'لايمكن إضافة أصناف للإشعار بعملات مختلفة'])->withInput($request->input());
        }

        $total_amount = floatval(round($request->quantity * $request->unit_price, 4));
        $total_amount_no_vat = floatval(round($total_amount - $request->total_discount, 4));
        $vat_amount_in_orig_curr = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00, 4));
        $vat_amount_in_vat_curr = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00 * $request->currency_rate, 4));
        $total_amount_with_vat = floatval(round($total_amount_no_vat + $vat_amount_in_orig_curr, 4));
        if (
            $total_amount != $request->total_amount ||
            $total_amount_no_vat != $request->total_amount_no_vat ||
            $vat_amount_in_vat_curr != $request->vat_amount ||
            $total_amount_with_vat != $request->total_amount_with_vat
        ) {
            return back()->withErrors(['error_msg' => 'خطأ فى حساب قيم العنصر'])->withInput($request->input());
        }

        $item = new NoticeItem([
            'invoice_id' => $invoice->id,
            'service_id' => $request->service_id,
            'service_description' => $request->service_description,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_amount' => $request->total_amount,
            'total_discount' => $request->total_discount,
            'total_amount_no_vat' => $request->total_amount_no_vat,
            'amount_currency_id' => $request->amount_currency_id,
            'vat_percentage' => $request->vat_percentage,
            'vat_amount' => $request->vat_amount,
            'vat_currency_id' => $request->vat_currency_id,
            'currency_rate' => $request->currency_rate,
            'total_amount_with_vat' => $request->total_amount_with_vat,
            'created_by' => Auth::user()->id,
        ]);

        $notice->total_amount += $request->total_amount;
        $notice->total_discount += $request->total_discount;
        $notice->total_amount_no_vat += $request->total_amount_no_vat;
        $notice->amount_currency_id = $request->amount_currency_id;
        $notice->vat_amount += $request->vat_amount;
        $notice->vat_currency_id = $request->vat_currency_id;
        $notice->currency_rate = $request->currency_rate;
        $notice->total_amount_with_vat += $request->total_amount_with_vat;

        try {
            DB::beginTransaction();
            $notice->noticeItems()->save($item);
            $notice->save();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية إضافة العنصر بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة العنصر'])->withInput($request->input());
        }

    }
    public function saveNotice(Request $request, Invoice $invoice, Notice $notice)
    {

        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'notes' => 'string|nullable',
            'amount_in_words' => 'string|required',
        ]);

        if ($notice->saved_by) {
            return back()->withErrors(['error_msg' => 'تم حفظ الإشعار مسبقا']);
        }

         //
        //         if ($notice->issue_date != date('Y-m-d')) {
        //             return back()->withErrors(['error_msg' => 'لايمكن حفظ الفاتورة بتاريخ أخر'])->withInput($request->input());
        //         }

        if (count($notice->noticeItems) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات للإشعار']);
        }
        if (Auth::user()->id == $notice->creator->id) {
            $notice->saved_by = Auth::user()->id;
            $notice->saved_at = date('Y-m-d H:i:s');
            // $notice->amount_in_words = $request->amount_in_words;
            $notice->notes = $request->notes;

            if ($notice->save()) {
                return back()->with('success_msg', 'تمت عملية حفظ الإشعار بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ الإشعار']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'الإشعار غير خاص بك']);
        }
    }




}
