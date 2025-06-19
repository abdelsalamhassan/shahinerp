<?php

namespace Modules\Einvoice\Http\Controllers;

use Carbon\Carbon;
use chillerlan\QRCode\QRCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Einvoice\Emails\InvoiceIssued;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Currency;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Entities\InvoiceItem;
use Modules\Einvoice\Entities\InvoiceMail;
use Modules\Einvoice\Entities\IssueType;
use Modules\Einvoice\Entities\Notice;
use Modules\Einvoice\Entities\NoticeItem;
use Modules\Einvoice\Entities\InvoiceType;
use Modules\Einvoice\Entities\PaymentType;
use Modules\Einvoice\Entities\PaymentTerm;
use Modules\Einvoice\Entities\Product;
use Modules\Einvoice\Entities\Service;
use Modules\Einvoice\Entities\TransactionType;
use Mpdf\Mpdf;
use NumberToWords\NumberToWords;
use Salla\ZATCA\GenerateQrCode;
use Salla\ZATCA\Tags\InvoiceDate;
use Salla\ZATCA\Tags\InvoiceTaxAmount;
use Salla\ZATCA\Tags\InvoiceTotalAmount;
use Salla\ZATCA\Tags\Seller;
use Salla\ZATCA\Tags\TaxNumber;
use function abort;
use function config;
use function Mpdf\unicode_hex;
use function round;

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

        $pageTitle  = "الفواتير";
        $companies  = Auth::user()->invoicedCompanies;
        $invTypes   = InvoiceType::all();
        $issTypes   = IssueType::all();
        $transTypes = TransactionType::all();
        $payTypes   = PaymentType::all();
        $payTerms   = PaymentTerm::all();
        $invoicesQB = Invoice::whereHas('customer.customerType.company', function (Builder $query) {
            $query->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
            $query->orWhereHas('supervisors',function(Builder $filter){
                $filter->where('supervisor_id',Auth::id());
            });
        })->with(['customer.customerType.company','creator']);
        if (Auth::user()->groups()->where('group_name','Einvoice Invoicer')->count()) {
//            $invoicesQB->where('created_by',Auth::id());
        }
        $invoices =  $invoicesQB->get();
        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $invoices = Invoice::with(['customer.customerType.company'])->get();
            $companies = Company::all();
        }
        return view('einvoice::invoices.invoices', compact('pageTitle','companies','invoices','invTypes','payTypes','payTerms','issTypes','transTypes'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //        dd($request->all());
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'company_id'                => 'required|integer|exists:companies,id',
            'customer_id'               => 'required|integer|exists:customers,id',
            'salesman_id'               => 'nullable|integer|exists:salesmen,id',
            'alpha_serial_number'       => "nullable|string|max:190|unique:invoices,alpha_serial_number,NULL,id,company_id,{$request["company_id"]}",//required
            'issue_date'                => 'required|date',
            'supply_date'               => 'nullable|date',
            'salesman2_id'              => 'nullable|integer|exists:salesmen,id',

            'invoice_payment_types'           => [
                'bail',
                'required',
                'array',
                'min:1',
                function ($attribute, $value, $fail) {
                    if (in_array(2,$value) && count($value) > 1) {
                        $fail('لا يمكن إختيار نوع الدفع آجل مع أنواع الدفع الأخرى');
                    }
                },
            ],
            'invoice_payment_types.*'         => 'integer|exists:payment_types,id',

            'payment_term_id'           => [
                Rule::requiredIf(function () use ($request) {
                    return (is_array($request->invoice_payment_types) && in_array(2,$request->invoice_payment_types));
                }),
                'integer',
                'exists:payment_terms,id'
            ],
            'company_bank_account_id'   => [
                Rule::requiredIf(function () use ($request) {
                    return (is_array($request->invoice_payment_types) && in_array(2,$request->invoice_payment_types));
                }),
                'integer',
                'exists:bank_accounts,id',
            ],

            'invoice_issue_types'           => 'nullable|array|min:1',
            'invoice_issue_types.*'         => 'nullable|integer|exists:issue_types,id',
            'invoice_transaction_types'     => 'nullable|array|min:1',
            'invoice_transaction_types.*'   => 'nullable|integer|exists:transaction_types,id',

            'company_address_id'        => 'required|integer|exists:addresses,id',
            'company_identifier_id'     => 'nullable|integer|exists:identifiers,id',
            'customer_address_id'       => [
                'nullable',
                Rule::requiredIf(function () use ($request) {
                    return !(Customer::find($request->customer_id)->is_individual);
                }),
                'integer',
                'exists:addresses,id',
            ],
            'customer_identifier_id'    => 'nullable|integer|exists:identifiers,id',
            'po_number'                 => 'nullable|string|max:190',
            'fabrication_number'        => 'nullable|string|max:190'
        ]);

        $invoice = new Invoice([
            'company_id'                => $request->company_id,
            'invoice_classification'    => $request->invoice_classification,
            'customer_id'               => $request->customer_id,
            'salesman_id'               => $request->salesman_id,
            'alpha_serial_number'       => $request->alpha_serial_number,
            'issue_date'                => Carbon::now()->toDateString(),//$request->issue_date,
            'supply_date'               => $request->supply_date?:Carbon::now()->toDateString(),
            'salesman2_id'              => $request->salesman2_id,
            'payment_term_id'           => $request->payment_term_id,
            'company_bank_account_id'   => $request->company_bank_account_id,
            'company_address_id'        => $request->company_address_id,
            'company_identifier_id'     => $request->company_identifier_id,
            'customer_address_id'       => $request->customer_address_id,
            'customer_identifier_id'    => $request->customer_identifier_id,
            'po_number'                 => $request->po_number,
            'fabrication_number'        => $request->fabrication_number,
            'created_by'                => auth()->user()->id,
        ]);

        $company                = Company::select(['invoice_serial_start'])->withCount('invoices')->findOrFail($request->company_id);
        $invoice->unique_id     = Str::uuid();
        $invoice->serial_number = $company->invoice_serial_start + $company->invoices_count;
        $invoice->is_simplified = Customer::findOrFail($request->customer_id)->is_individual;
        $invoice->invoice_type_id =$invoice->is_simplified?2:1;

        try{
            DB::beginTransaction();
            $invoice->save();
            $invoice->paymentTypes()->attach($request->invoice_payment_types);
            $invoice->issueTypes()->attach($request->invoice_issue_types);
            $invoice->transactionTypes()->attach($request->invoice_transaction_types);
            DB::commit();

            return redirect(url('/einvoice/Invoices/' . $invoice->id))->with('success_msg', 'تمت عملية إنشاء الفاتورة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة'])->withInput($request->input());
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
        $invoice->load('customer.customerType.company.services','customer.customerType.company.invoicers','customer.customerType.company.supervisors','invoiceItems.billable','invoiceItems.amountCurrency','invoiceItems.vatCurrency','notices','companyBankAccount.bank');
//        dd($invoice->invoiceItems);

        if(
            ! ($invoice->customer->customerType->company->invoicers->contains('id',Auth::id()) /*&& $invoice->created_by == Auth::id()*/) &&
            ! $invoice->customer->customerType->company->supervisors->contains('id',Auth::id()) &&
            ! Auth::user()->groups()->where('group_name','System Administrator')->count()
        )
        {
            abort(404);
        }
        $services = $invoice->company->services;
        $products = $invoice->company->products;
        $currencies = Currency::all();

        // create the number to words "manager" class
        $numberToWords          = new NumberToWords();
        $currencyTransformer    = $numberToWords->getCurrencyTransformer('ar');
        $amount_in_wrods        = $invoice->total_amount_with_vat>0?'فقط '.$currencyTransformer->toWords($invoice->total_amount_with_vat*100, $invoice->amountCurrency->code_en).' لا غير':'';
        return view('einvoice::invoices.show',compact('invoice','services','products','currencies','pageTitle','amount_in_wrods'));
    }

    public function calculateInvoiceItem(Request $request, Invoice $invoice)
    {
        if(!$request->ajax()){
            abort(404);
        }
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'quantity'                  => 'required|numeric|min:0.0001',
            'unit_price'                => 'required|numeric|min:0.0001',
            'total_discount'            => 'required|numeric|min:0',
            'vat_percentage'            => 'required|numeric|min:0',
            'currency_rate'             => 'required|numeric|min:0.0001'
        ]);
        $total_amount              = floatval(round($request->quantity * $request->unit_price,4));
        $total_amount_no_vat       = floatval(round($total_amount - $request->total_discount,4));
        $vat_amount_in_orig_curr   = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00,4));
        $vat_amount_in_vat_curr    = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00 * $request->currency_rate,4));
        $total_amount_with_vat     = floatval(round($total_amount_no_vat + $vat_amount_in_orig_curr,4));

        return response()->json([
            'status'    => 1,
            'message'   => '',
            'data'      => [
                'quantity'                  => $request->quantity,
                'unit_price'                => $request->unit_price,
                'total_discount'            => $request->total_discount,
                'vat_percentage'            => $request->vat_percentage,
                'currency_rate'             => $request->currency_rate,
                'total_amount'              => $total_amount,
                'total_amount_no_vat'       => $total_amount_no_vat,
                'vat_amount_in_orig_curr'   => $vat_amount_in_orig_curr,
                'vat_amount_in_vat_curr'    => $vat_amount_in_vat_curr,
                'total_amount_with_vat'     => $total_amount_with_vat
            ]
        ]);
    }

    public function addInvoiceItem(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'billable_type'             => 'required|string|in:Service,Product',
            'billable_id'               => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($request) {
                    $serviceExists = $request->billable_type=='Service'?Service::find($value):Product::find($value);
                    if (!$serviceExists) {
                        $fail('لم يتم التعرف على الصنف المختار');
                    }
                }
            ],
            'service_description'       => 'required|string',
            'quantity'                  => 'required|numeric|min:0.0001',
            'unit_price'                => 'required|numeric|min:0.0001',
            'total_amount'              => 'required|numeric|min:0.0001',
            'total_discount'            => 'required|numeric|min:0',
            'total_amount_no_vat'       => 'required|numeric|min:0.0001',
            'amount_currency_id'        => 'required|integer|exists:currencies,id',
            'vat_percentage'            => 'required|numeric|min:0',
            'vat_amount'                => 'required|numeric|min:0',
            'vat_currency_id'           => 'required|integer|exists:currencies,id',
            'currency_rate'             => 'required|numeric|min:0.0001',
            'total_amount_with_vat'     => 'required|numeric|min:0.0001'
        ]);

        if($invoice->saved_by){
            return back()->withErrors(['error_msg'=>'لايمكن إضافة أصناف للفاتورة المحفوظة'])->withInput($request->input());
        }

        if($invoice->issue_date != date('Y-m-d') && !Auth::user()->groups()->where('group_name','System Administrator')->count()){
            return back()->withErrors(['error_msg'=>'لايمكن إضافة أصناف للفاتورة بتاريخ أخر'])->withInput($request->input());
        }

        $is_vat_default_curr = Currency::where([
            'id'        => $request->vat_currency_id,
            'is_default'=> true
        ])->get();
        if(count($is_vat_default_curr) !== 1){
            return back()->withErrors(['error_msg'=>'يجب أن تكون العملة المستخدمة للضريبة هى عملة البلد'])->withInput($request->input());
        }

        $differentCurrencyItems = $invoice->invoiceItems()->where('amount_currency_id','!=',$request->amount_currency_id)->get();
        if(count($differentCurrencyItems) > 0){
            return back()->withErrors(['error_msg'=>'لايمكن إضافة أصناف للفاتورة بعملات مختلفة'])->withInput($request->input());
        }

        $total_amount              = floatval(round($request->quantity * $request->unit_price,4));
        $total_amount_no_vat       = floatval(round($total_amount - $request->total_discount,4));
        $vat_amount_in_orig_curr   = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00,4));
        $vat_amount_in_vat_curr    = floatval(round($total_amount_no_vat * $request->vat_percentage / 100.00 * $request->currency_rate,4));
        $total_amount_with_vat     = floatval(round($total_amount_no_vat + $vat_amount_in_orig_curr,4));

        if(
            $total_amount           != round($request->total_amount,4) ||
            $total_amount_no_vat    != round($request->total_amount_no_vat,4) ||
            $vat_amount_in_vat_curr != round($request->vat_amount,4) ||
            $total_amount_with_vat  != round($request->total_amount_with_vat,4)
        ){
            return back()->withErrors(['error_msg'=>'خطأ فى حساب قيم العنصر'])->withInput($request->input());
        }

        $item = new InvoiceItem([
            'invoice_id'            => $invoice->id,
            'billable_id'           => $request->billable_id,
            'billable_type'         => $request->billable_type,
            'service_description'   => $request->service_description,
            'quantity'              => $request->quantity,
            'unit_price'            => $request->unit_price,
            'total_amount'          => round($request->total_amount,4),
            'total_discount'        => $request->total_discount,
            'discount_percentage'   => round($request->total_discount / $total_amount * 100.00,4),
            'total_amount_no_vat'   => round($request->total_amount_no_vat,4),
            'amount_currency_id'    => $request->amount_currency_id,
            'vat_percentage'        => $request->vat_percentage,
            'vat_amount'            => round($request->vat_amount,4),
            'vat_currency_id'       => $request->vat_currency_id,
            'currency_rate'         => $request->currency_rate,
            'total_amount_with_vat' => round($request->total_amount_with_vat,4),
            'created_by'            => Auth::user()->id
        ]);
        $invoice->total_amount          += round($request->total_amount,4);
		$invoice->total_discount        += $request->total_discount;
		$invoice->discount_percentage   = round($invoice->total_discount / $invoice->total_amount * 100.00,4);
		$invoice->total_amount_no_vat   += round($request->total_amount_no_vat,4);
		$invoice->amount_currency_id    = $request->amount_currency_id;
		$invoice->vat_amount            += round($request->vat_amount,4);
		$invoice->vat_currency_id       = $request->vat_currency_id;
		$invoice->currency_rate         = $request->currency_rate;
		$invoice->total_amount_with_vat += round($request->total_amount_with_vat,4);

		$invoice->vat_percentage        = round($invoice->vat_amount * 100.00 / $invoice->total_amount_no_vat,4);
        /*
         * vatAmount = totNoVat*vatPercentage/100;
         * */

        try{
            DB::beginTransaction();
            $invoice->invoiceItems()->save($item);
            $invoice->save();
            DB::commit();

            return back()->with('success_msg','تمت عملية إضافة العنصر بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة العنصر'])->withInput($request->input());
        }
    }

    public function deleteInvoiceItem(Request $request ,  InvoiceItem $item)
    {
        if (!(Auth::user()->hasPermission('Einvoice Invoices', 'Delete'))) {
            abort(403);
        }

        if($item->invoice->is_saved){
            return back()->withErrors(['error_msg' => 'You Can Not Delete Item From Saved Invoice']);

        }


        $item->invoice->total_amount          -= $item->total_amount;
        $item->invoice->total_discount        -= $item->total_discount;
        $item->invoice->discount_percentage    = $item->invoice->total_amount>0?round($item->invoice->total_discount / $item->invoice->total_amount * 100.00,4):0;
        $item->invoice->total_amount_no_vat   -= $item->total_amount_no_vat;
        $item->invoice->vat_amount            -= $item->vat_amount;
        $item->invoice->total_amount_with_vat -= $item->total_amount_with_vat;

        try {
            DB::beginTransaction();
            $item->invoice->save();
            $item->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }

    public function saveInvoice(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notes'             => 'string|nullable',
            'amount_in_words'   => 'string|required'
        ]);

        if($invoice->saved_by){
            return back()->withErrors(['error_msg'=>'تم حفظ الفاتورة مسبقا']);
        }

        if($invoice->issue_date != date('Y-m-d') && !Auth::user()->groups()->where('group_name','System Administrator')->count()){
            return back()->withErrors(['error_msg'=>'لايمكن حفظ الفاتورة بتاريخ أخر'])->withInput($request->input());
        }

        if(count($invoice->invoiceItems) < 1){
            return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف أو خدمات للفاتورة']);
        }
        if(Auth::user()->id == $invoice->creator->id || Auth::user()->groups()->where('group_name','System Administrator')->count()){
            $invoice->saved_by          = Auth::user()->id;
            $invoice->saved_at          = date('Y-m-d H:i:s');
            $invoice->amount_in_words   = $request->amount_in_words;
            $invoice->notes             = $request->notes;
            $invoice->qr_data           = GenerateQrCode::fromArray([
                new Seller($invoice->company->name_ar), // seller name
                new TaxNumber($invoice->company->vat_no??$invoice->company->group_vat_no), // seller tax number
                new InvoiceDate(Carbon::parse($invoice->created_at)->toIso8601ZuluString()), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
                new InvoiceTotalAmount($invoice->total_amount_with_vat), // invoice total amount
                new InvoiceTaxAmount($invoice->vat_amount) // invoice tax amount
                // TODO :: Support others tags
            ])->toBase64();
            try{
                DB::beginTransaction();
                $invoice->save();
                $pdfPath = $this->generateInvoice($invoice);
                if (!$pdfPath) {
                    throw new Exception('Failed to generate invoice file');
                }
                $invoice->pdf_path = $pdfPath;
                $invoice->save();
                DB::commit();

                return back()->with('success_msg','تمت عملية حفظ الفاتورة بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الفاتورة'])->withInput($request->input());
            }
        }else{
            return back()->withErrors(['error_msg'=>'الفاتورة غير خاصة بك']);
        }
    }

    private function generateInvoice(Invoice $invoice){
        $invoice->load([
            'customer.customerType.company',
            'customer.address',
            'company.address.city',
            'company.address.country',
            'customer.address.city',
            'customer.address.country',
            'salesman',
            'salesman2',
            'invoiceItems.billable'
        ]);
        //Salla Zatca
        if(!$invoice->qr_data){
            $invoice->qr_data = GenerateQrCode::fromArray([
                new Seller($invoice->company->name_ar), // seller name
                new TaxNumber($invoice->company->vat_no??$invoice->company->group_vat_no), // seller tax number
                new InvoiceDate(Carbon::parse($invoice->created_at)->toIso8601ZuluString()), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
                new InvoiceTotalAmount($invoice->total_amount_with_vat), // invoice total amount
                new InvoiceTaxAmount($invoice->vat_amount) // invoice tax amount
                // TODO :: Support others tags
            ])->toBase64();
            $invoice->save();
        }
        $qrStringBase64 = (new QRCode())->render($invoice->qr_data);
        /*GenerateQrCode::fromArray([
            new Seller($invoice->company->name_ar), // seller name
            new TaxNumber($invoice->company->vat_no), // seller tax number
            new InvoiceDate(Carbon::parse($invoice->created_at)->toIso8601ZuluString()), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
            new InvoiceTotalAmount($invoice->total_amount_with_vat), // invoice total amount
            new InvoiceTaxAmount($invoice->vat_amount) // invoice tax amount
            // TODO :: Support others tags
        ])->render();*/

        $html = View::make('einvoice::print.'.($invoice->is_simplified?'simple_invoice':'invoice_vat'),compact('invoice','qrStringBase64'));

        $mpdf = new \Mpdf\Mpdf([
            'PDFA' => true,
            'PDFAauto' => true,
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 8,
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_header' => 0,
            'margin_footer' => 0,
            'autoLangToFont' => true,
            'autoArabic' => true,
            'default_font' => 'Arial',
            'font-family' => 'Arial',
            'orientation' => ($invoice->is_simplified?'P':'L'),
            'setAutoTopMargin'=>'stretch',
            'setAutoBottomMargin'=>'stretch'
        ]);
        /*if($invoice->company->watermark){
            $mpdf->SetWatermarkImage(url(Storage::url($invoice->company->watermark)),0.1,'D',$invoice->is_simplified?array(0,0):array(50,-40));
            $mpdf->showWatermarkImage = true;
        }*/
//        $mpdf->setFooter('{PAGENO}');
        $mpdf->WriteHTML($html);
        $content    =  $mpdf->Output('einvoice_'.$invoice->id.'_'.$invoice->serial_number.'.pdf','S');
        $pdfPath    = 'einvoice/invoice/pdf/invoice_'.$invoice->id.'.pdf';
        $is_saved   = Storage::put($pdfPath, $content);
        if($is_saved){
            return $pdfPath;
        }
        return false;
    }

    public function printInvoice(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Read')) {
            abort(403);
        }
        $request->validate([
            'invoice_id' => 'required|integer|exists:invoices,id'
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        $invoice->load([
            'customer.customerType.company',
            'customer.address',
            'customer.businessCustomer',
            'customer.individualCustomer',
            'customer.address',
            'company.address.city',
            'company.address.country',
            'customer.address.city',
            'customer.address.country',
            'salesman',
            'salesman2',
            'invoiceItems.billable'
        ]);
        if(!$invoice->saved_by){
            return back()->withErrors(['error_msg'=>'يجب حفظ الفاتورة أولا']);
        }

        if((!$invoice->pdf_path) && Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            try{
//                DB::beginTransaction();
                $pdfPath = $this->generateInvoice($invoice);
                if(!$pdfPath){
                    throw new Exception('Failed to generate invoice file');
                }
                $invoice->pdf_path = $pdfPath;
                if(!$invoice->save()){
                    throw new Exception('Failed to save invoice file data');
                }
//                DB::commit();

//                return back()->with('success_msg','تمت عملية حفظ الفاتورة بنجاح');
            }catch (Exception $e){
//                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الفاتورة'])->withInput($request->input());
            }
        }
        if($invoice->pdf_path){
            return Storage::response($invoice->pdf_path,'einvoice_'.$invoice->serial_number.'.pdf');
//            return Storage::download($invoice->pdf_path,'einvoice_'.$invoice->serial_number.'.pdf');
        }
        abort(404);
    }

    public function sendInvoice(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Invoices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'invoice_id' => 'required|integer|exists:invoices,id'
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        $invoice->load([
            'customer',
            'company'
        ]);
        if(!$invoice->saved_by){
            return back()->withErrors(['error_msg'=>'يجب حفظ الفاتورة أولا']);
        }

        if(!$invoice->pdf_path) {
            return back()->withErrors(['error_msg'=>'يجب طباعة الفاتورة أولا']);
        }

        if(!$invoice->customer->email) {
            return back()->withErrors(['error_msg'=>'يجب إدخال البريد الإلكترونى للعميل']);
        }

        try {
            $invoiceMail = new InvoiceMail([
                'mailable_id' => $invoice->id,
                'mailable_type' => 'Invoice',
                'created_by' => Auth::id(),
                'recipient' => $invoice->customer->email
            ]);
            if ($invoiceMail->save()) {
                Mail::to($invoice->customer->email)->cc(Auth::user()->email)->bcc(config('custom.userMailBCC'))->queue(new InvoiceIssued($invoice));
            }
            $invoiceMail->is_successful = true;
            $invoiceMail->save();
            return back()->with(['success_msg' => 'تم إرسال البريد الإلكترونى للعميل']);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->withErrors(['error_msg' => 'فشلت عملية إرسال البريد الإلكترونى للعميل']);
        }
    }

    public function inject(Invoice $invoice){
        $mpdf = new \Mpdf\Mpdf([
            'PDFA' => true,
            'PDFAauto' => true,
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
            'orientation' => ($invoice->is_simplified?'P':'L')
        ]);

        $mpdf->SetDocTemplate(storage_path('app/'.$invoice->pdf_path),true);
        $mpdf->SetAssociatedFiles([[
            'name' => 'invoice.xml',
            'mime' => 'text/xml',
            'description' => 'some description',
            'AFRelationship' => 'Alternative',
            'path' => storage_path('app/'.$invoice->xml_path)
        ]]);
        $content    =  $mpdf->Output('einvoice_'.$invoice->id.'_'.$invoice->serial_number.'.pdf','S');
        $pdfPath    = 'einvoice/invoice/mix/invoice_'.$invoice->id.'.pdf';
        $is_saved   = Storage::put($pdfPath, $content);
//        dd(storage_path('app/'.$invoice->xml_path));
//        return Storage::download($invoice->pdf_path,'einvoice_'.$invoice->serial_number.'.pdf');
//        return Storage::download($invoice->xml_path,'einvoice_'.$invoice->serial_number.'.xml');
    }

    public function generateTLV(Invoice $invoice){
        /*$invoice->qr_data           = GenerateQrCode::fromArray([
            new Seller($invoice->company->name_ar), // seller name
            new TaxNumber($invoice->company->vat_no), // seller tax number
            new InvoiceDate(Carbon::parse($invoice->created_at)->toIso8601ZuluString()), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
            new InvoiceTotalAmount($invoice->total_amount_with_vat), // invoice total amount
            new InvoiceTaxAmount($invoice->vat_amount) // invoice tax amount
            // TODO :: Support others tags
        ])->toBase64();*/

        $hexStr = '';
        $hexStr.= sprintf("%02X",1).sprintf("%02X",strlen($invoice->company->name_ar)).bin2hex(strval($invoice->company->name_ar));
        $hexStr.= sprintf("%02X",2).sprintf("%02X",strlen($invoice->company->vat_no)).bin2hex(strval($invoice->company->vat_no));
        $hexStr.= sprintf("%02X",3).sprintf("%02X",strlen(Carbon::parse($invoice->created_at)->toIso8601ZuluString())).bin2hex(Carbon::parse($invoice->created_at)->toIso8601ZuluString());
        $hexStr.= sprintf("%02X",4).sprintf("%02X",strlen(strval($invoice->total_amount_with_vat))).bin2hex(strval($invoice->total_amount_with_vat));
        $hexStr.= sprintf("%02X",5).sprintf("%02X",strlen(strval($invoice->vat_amount))).bin2hex(strval($invoice->vat_amount));
        $binStr = hex2bin($hexStr);
        $B64STR = base64_encode($binStr);
        echo $hexStr;
        echo '<br />';
        echo $binStr;
        echo '<br />';
        echo $B64STR;
        echo '<br />';
        echo $invoice->qr_data;
    }

    public function getTLV(Invoice $invoice)
    {
        $hexArr = [];
        $hexArr[] = sprintf("%02X",'1');
        $hexArr[] = sprintf("%02X",'12');
        $hexArr[] = bin2hex('الجواهري العربي');
        $hexArr[] = sprintf("%02X",2);
        $hexArr[] = sprintf("%02X",15);
        $hexArr[] = bin2hex('310122393500003');
        $hexArr[] = sprintf("%02X",3);
        $hexArr[] = sprintf("%02X",20);
        $hexArr[] = bin2hex('2022-04-25T15:30:00Z');
        $hexArr[] = sprintf("%02X",4);
        $hexArr[] = sprintf("%02X",7);
        $hexArr[] = bin2hex('1000.00');
        $hexArr[] = sprintf("%02X",5);
        $hexArr[] = sprintf("%02X",6);
        $hexArr[] = bin2hex('150.00');
        echo '<pre>';
        print_r($hexArr);
        echo '</pre>';
        $hexStr = implode('',$hexArr);
        echo $hexStr;
        echo '<br />';
        $binStr = pack('H*',$hexStr);
        echo $binStr;
        echo '<br />';
        echo base64_encode($binStr);
    }
}
