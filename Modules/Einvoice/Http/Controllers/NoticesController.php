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
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Einvoice\Emails\InvoiceIssued;
use Modules\Einvoice\Emails\NoticeIssued;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\CreditType;
use Modules\Einvoice\Entities\Currency;
use Modules\Einvoice\Entities\Customer;
use Modules\Einvoice\Entities\Invoice;
use Modules\Einvoice\Entities\InvoiceItem;
use Modules\Einvoice\Entities\InvoiceMail;
use Modules\Einvoice\Entities\IssueType;
use Modules\Einvoice\Entities\Notice;
use Modules\Einvoice\Entities\NoticeItem;
use Modules\Einvoice\Entities\NoticeType;
use Modules\Einvoice\Entities\PaymentTerm;
use Modules\Einvoice\Entities\PaymentType;
use Modules\Einvoice\Entities\Product;
use Modules\Einvoice\Entities\Service;
use Modules\Einvoice\Entities\TransactionType;
use NumberToWords\NumberToWords;
use Salla\ZATCA\GenerateQrCode;
use Salla\ZATCA\Tags\InvoiceDate;
use Salla\ZATCA\Tags\InvoiceTaxAmount;
use Salla\ZATCA\Tags\InvoiceTotalAmount;
use Salla\ZATCA\Tags\Seller;
use Salla\ZATCA\Tags\TaxNumber;
use function abort;
use function auth;
use function back;
use function compact;
use function config;
use function count;
use function date;
use function dd;
use function floatval;
use function in_array;
use function intval;
use function is_array;
use function redirect;
use function round;
use function url;

class NoticesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Read') && !Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.notices');

        $noticesQB = Notice::whereHas('customer.customerType.company', function (Builder $query) {
            $query->whereHas('invoicers',function(Builder $filter){
                $filter->where('invoicer_id',Auth::id());
            });
            $query->orWhereHas('supervisors',function(Builder $filter){
                $filter->where('supervisor_id',Auth::id());
            });
        })->with(['invoice.customer', 'invoice.company','amountCurrency']);
        if (Auth::user()->groups()->where('group_name','Einvoice Invoicer')->count()) {
//            $invoicesQB->where('created_by',Auth::id());
        }
        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {

            $noticesQB = Notice::with('invoice.customer', 'invoice.company','amountCurrency');
            $companies = Company::all();
        }
        $notices =  $noticesQB->get();

        return view('einvoice::notices.index', compact('pageTitle', 'notices'));
    }

    public function create($id=null)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }
        $pageTitle = 'الإشعارات';

        $invoice = $id?Invoice::findOrFail($id):null;
        if ($id == null || ($id != null && $invoice->saved_by)) {
            if($invoice) {
                $invoice->load('customer.customerType', 'company.bankAccounts.bank');
            }
            $companies      = Auth::user()->invoicedCompanies;
            $noticeTypes    = NoticeType::all();
            $creditTypes    = CreditType::all();
            $issTypes       = IssueType::all();
            $transTypes     = TransactionType::all();
            $payTypes       = PaymentType::all();
            $payTerms       = PaymentTerm::all();

            if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
                $companies = Company::all();
            }
            return view('einvoice::notices.addNotice', compact('pageTitle', 'invoice', 'companies', 'noticeTypes', 'creditTypes', 'payTypes', 'payTerms', 'issTypes', 'transTypes'));
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن إضافة إشعار لفاتورة تحت الإنشاء']);
        }
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'invoice_id'            => 'sometimes|integer|exists:invoices,id',
            'credit_type_id'        => 'required|integer|exists:credit_types,id',
            'alpha_serial_number'   => "nullable|string|max:190|unique:notices,alpha_serial_number,NULL,id,company_id,".($request->company_id?','.$request->company_id:Invoice::findOrFail($request->invoice_id)->company_id),//required
            'issue_date'            => 'required|date',
            'supply_date'           => 'nullable|date',
            'notice_payment_types'           => [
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
            'notice_payment_types.*'         => 'integer|exists:payment_types,id',
            'payment_term_id'           => [
                Rule::requiredIf(function () use ($request) {
                    return (is_array($request->notice_payment_types) && in_array(2,$request->notice_payment_types));
                }),
                'integer',
                'exists:payment_terms,id'

            ],
            'company_bank_account_id'   => [
                Rule::requiredIf(function () use ($request) {
                    return (is_array($request->notice_payment_types) && in_array(2,$request->notice_payment_types));
                }),
                'integer',
                'exists:bank_accounts,id',
            ],
            'notice_issue_types'           => 'nullable|array|min:1',
            'notice_issue_types.*'         => 'nullable|integer|exists:issue_types,id',
            'notice_transaction_types'     => 'nullable|array|min:1',
            'notice_transaction_types.*'   => 'nullable|integer|exists:transaction_types,id',
            'issue_reason'                 => 'required|string|max:190'
        ]);

        $invoice = $request->invoice_id?Invoice::findOrFail($request->invoice_id):null;
        /*if ($invoice && ($invoice->id !== intval($request->invoice_id))) {
            return back()->withErrors(['error_msg' => 'خطأ فى بيانات الفاتورة']);
        }*/

        $notice = new Notice([
            'invoice_id'                => $request->invoice_id,
            'company_id'                => $invoice?$invoice->company_id:$request->company_id,
            'customer_id'               => $invoice?$invoice->customer_id:$request->customer_id,
            'alpha_serial_number'       => $request->alpha_serial_number,
            'issue_date'                => Carbon::now()->toDateString(),//$request->issue_date,
            'supply_date'               => $request->supply_date?:Carbon::now()->toDateString(),
            'payment_term_id'           => $request->payment_term_id,
            'credit_type_id'            => $request->credit_type_id,
            'company_bank_account_id'   => $request->company_bank_account_id,
            'company_address_id'        => $invoice?$invoice->company_address_id:$request->company_address_id,
            'company_identifier_id'     => $invoice?$invoice->company_identifier_id:$request->company_identifier_id,
            'customer_address_id'       => $invoice?$invoice->customer_address_id:$request->customer_address_id,
            'customer_identifier_id'    => $invoice?$invoice->customer_identifier_id:$request->customer_identifier_id,
            'issue_reason'              => $request->issue_reason,
            'created_by'                => auth()->user()->id
        ]);

        $company                    = Company::select(['notice_serial_start'])->withCount('notices')->findOrFail($invoice?$invoice->company_id:$request->company_id);
        $notice->unique_id          = Str::uuid();
        $notice->serial_number      = $company->notice_serial_start + $company->notices_count;
        $notice->notice_type_id     = $invoice?$invoice->invoice_type_id:$request->notice_type_id;
        $notice->is_simplified      = $invoice?$invoice->is_simplified:$notice->notice_type_id==2;
        $notice->is_credit          = $request->credit_type_id==2;

        try{
            DB::beginTransaction();
            $notice->save();
            $notice->paymentTypes()->attach($request->notice_payment_types);
            $notice->issueTypes()->attach($request->notice_issue_types);
            $notice->transactionTypes()->attach($request->notice_transaction_types);
            DB::commit();

            return redirect(url('/einvoice/notices/' . $notice->id))->with('success_msg', 'تمت عملية إنشاء الإشعار بنجاح');
        }catch (\Throwable $e){
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الإشعار'.$e->getMessage()])->withInput($request->input());
        }
    }

    public function show(Notice $notice)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices ', 'Read')) {
            abort(403);
        }
        $pageTitle = " الإشعارات";
        $notice->load('invoice','customer.customerType.company.services','customer.customerType.company.invoicers','customer.customerType.company.supervisors','noticeItems.billable','noticeItems.amountCurrency','noticeItems.vatCurrency','companyBankAccount.bank');

        if(
            ! ($notice->customer->customerType->company->invoicers->contains('id',Auth::id())/* && $notice->created_by == Auth::id()*/) &&
            ! $notice->customer->customerType->company->supervisors->contains('id',Auth::id()) &&
            ! Auth::user()->groups()->where('group_name','System Administrator')->count()
        )
        {
            abort(404);
        }
        $services = $notice->company->services;
        $products = $notice->company->products;
        $currencies = Currency::all();

        // create the number to words "manager" class
        $numberToWords = new NumberToWords();
        $currencyTransformer = $numberToWords->getCurrencyTransformer('ar');
        $amount_in_wrods = $notice->total_amount_with_vat > 0 ? 'فقط ' . $currencyTransformer->toWords($notice->total_amount_with_vat * 100, $notice->amountCurrency->code_en) . ' لا غير' : '';

        return view('einvoice::notices.notice', compact( 'notice', 'services', 'products','currencies', 'pageTitle', 'amount_in_wrods'));
    }

    public function addNoticeItem(Request $request, Notice $notice){

        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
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
            'service_description'       => 'required|string|max:190',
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

        if($notice->saved_by){
            return back()->withErrors(['error_msg'=>'لايمكن إضافة أصناف للإشعار المحفوظ'])->withInput($request->input());
        }

        if($notice->issue_date != date('Y-m-d') && !Auth::user()->groups()->where('group_name','System Administrator')->count()){
            return back()->withErrors(['error_msg'=>'لايمكن إضافة أصناف للإشعار بتاريخ أخر'])->withInput($request->input());
        }

        $is_vat_default_curr = Currency::where([
            'id'        => $request->vat_currency_id,
            'is_default'=> true
        ])->get();
        if(count($is_vat_default_curr) !== 1){
            return back()->withErrors(['error_msg'=>'يجب أن تكون العملة المستخدمة للضريبة هى عملة البلد'])->withInput($request->input());
        }

        $differentCurrencyItems = $notice->noticeItems()->where('amount_currency_id','!=',$request->amount_currency_id)->get();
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

        $item = new NoticeItem([
            'notice_id'             => $notice->id,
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
        $notice->total_amount          += round($request->total_amount,4);
        $notice->total_discount        += $request->total_discount;
        $notice->discount_percentage   = round($notice->total_discount / $notice->total_amount * 100.00,4);
        $notice->total_amount_no_vat   += round($request->total_amount_no_vat,4);
        $notice->amount_currency_id    = $request->amount_currency_id;
        $notice->vat_amount            += round($request->vat_amount,4);
        $notice->vat_currency_id       = $request->vat_currency_id;
        $notice->currency_rate         = $request->currency_rate;
        $notice->total_amount_with_vat += round($request->total_amount_with_vat,4);

        $notice->vat_percentage        = round($notice->vat_amount * 100.00 / $notice->total_amount_no_vat,4);

        try{
            DB::beginTransaction();
            $notice->noticeItems()->save($item);
            $notice->save();
            DB::commit();

            return back()->with('success_msg','تمت عملية إضافة العنصر بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة العنصر'])->withInput($request->input());
        }
    }

    public function deleteNoticeItem(Request $request ,  NoticeItem $item)
    {
        if (!(Auth::user()->hasPermission('Einvoice Notices', 'Delete'))) {
            abort(403);
        }

        if($item->notice->is_saved){
            return back()->withErrors(['error_msg' => 'You Can Not Delete Item From Saved Notice']);

        }

        $item->notice->total_amount          -= $item->total_amount;
        $item->notice->total_discount        -= $item->total_discount;
        $item->notice->discount_percentage    = round($item->notice->total_discount / $item->notice->total_amount * 100.00,4);
        $item->notice->total_amount_no_vat   -= $item->total_amount_no_vat;
        $item->notice->vat_amount            -= $item->vat_amount;
        $item->notice->total_amount_with_vat -= $item->total_amount_with_vat;

        try {
            DB::beginTransaction();
            $item->notice->save();
            $item->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }

    public function saveNotice(Request $request, Notice $notice)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }

        $request->validate([
            'notes'             => 'string|nullable',
            'amount_in_words'   => 'string|required',
        ]);

        if ($notice->saved_by) {
            return back()->withErrors(['error_msg' => 'تم حفظ الإشعار مسبقا']);
        }

         if ($notice->issue_date != date('Y-m-d') && !Auth::user()->groups()->where('group_name','System Administrator')->count()) {
             return back()->withErrors(['error_msg' => 'لايمكن حفظ الإشعار بتاريخ أخر'])->withInput($request->input());
         }

        if (count($notice->noticeItems) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات للإشعار']);
        }
        if (Auth::user()->id == $notice->creator->id) {
            $notice->saved_by           = Auth::user()->id;
            $notice->saved_at           = date('Y-m-d H:i:s');
            $notice->amount_in_words    = $request->amount_in_words;
            $notice->notes              = $request->notes;
            $notice->qr_data            = GenerateQrCode::fromArray([
                new Seller($notice->company->name_ar), // seller name
                new TaxNumber($notice->company->vat_no), // seller tax number
                new InvoiceDate(Carbon::parse($notice->created_at)->toIso8601ZuluString()), // notice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
                new InvoiceTotalAmount($notice->total_amount_with_vat), // notice total amount
                new InvoiceTaxAmount($notice->vat_amount) // notice tax amount
                // TODO :: Support others tags
            ])->toBase64();

            try{
                DB::beginTransaction();
                $notice->save();
                $pdfPath         = $this->generateNotice($notice);
                if(!$pdfPath){
                    throw new Exception('Failed to generate notice file');
                }
                $notice->pdf_path  = $pdfPath;
                $notice->save();
                DB::commit();

                return back()->with('success_msg','تمت عملية حفظ الإشعار بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الإشعار'])->withInput($request->input());
            }
        } else {
            return back()->withErrors(['error_msg' => 'الإشعار غير خاص بك']);
        }
    }

    private function generateNotice(Notice $notice){
        $notice->load([
            'customer.customerType.company',
            'customer.address',
            'company.address.city',
            'company.address.country',
            'customer.address.city',
            'customer.address.country',
            'noticeItems.billable'
        ]);
        //Salla Zatca
        $qrStringBase64 = (new QRCode())->render($notice->qr_data);

        $html = View::make('einvoice::print.'.($notice->is_simplified?'simple_notice':'notice_vat'),compact('notice','qrStringBase64'));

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
            'autoLangToFont'=>true,
            'autoArabic'=>true,
            'default_font' => 'Arial',
            'font-family' => 'Arial',
            'orientation' => ($notice->is_simplified?'P':'L')
        ]);

        $mpdf->WriteHTML($html);
        $content    =  $mpdf->Output('einvoice_notice_'.$notice->id.'_'.$notice->serial_number.'.pdf','S');
        $pdfPath    = 'einvoice/notice/pdf/notice_'.$notice->id.'.pdf';
        $is_saved   = Storage::put($pdfPath, $content);
        if($is_saved){
            return $pdfPath;
        }
        return false;
    }

    public function printNotice(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Read')) {
            abort(403);
        }
        $request->validate([
            'notice_id' => 'required|integer|exists:notices,id'
        ]);

        $notice = Notice::findOrFail($request->notice_id);
        $notice->load([
            'customer.customerType.company',
            'customer.address',
            'customer.businessCustomer',
            'customer.individualCustomer',
            'customer.address',
            'company.address.city',
            'company.address.country',
            'customer.address.city',
            'customer.address.country',
            'noticeItems.billable'
        ]);
        if(!$notice->saved_by){
            return back()->withErrors(['error_msg'=>'يجب حفظ الإشعار أولا']);
        }

        if((!$notice->pdf_path) && Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            try{
//                DB::beginTransaction();
                $pdfPath = $this->generateNotice($notice);
                if(!$pdfPath){
                    throw new Exception('Failed to generate notice file');
                }
                $notice->pdf_path = $pdfPath;
                if(!$notice->save()){
                    throw new Exception('Failed to save notice file data');
                }
//                DB::commit();

//                return back()->with('success_msg','تمت عملية حفظ الإشعار بنجاح');
            }catch (Exception $e){
//                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الإشعار'])->withInput($request->input());
            }
        }
        if($notice->pdf_path){
            return Storage::response($notice->pdf_path,'einvoice_notice_'.$notice->serial_number.'.pdf');
//            return Storage::download($notice->pdf_path,'einvoice_notice_'.$notice->serial_number.'.pdf');
        }
        abort(404);
    }

    public function sendNotice(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice Notices', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notice_id' => 'required|integer|exists:notices,id'
        ]);

        $notice = Notice::findOrFail($request->notice_id);
        $notice->load([
            'customer',
            'company'
        ]);
        if(!$notice->saved_by){
            return back()->withErrors(['error_msg'=>'يجب حفظ الإشعار أولا']);
        }

        if(!$notice->pdf_path) {
            return back()->withErrors(['error_msg'=>'يجب طباعة الإشعار أولا']);
        }

        if(!$notice->customer->email) {
            return back()->withErrors(['error_msg'=>'يجب إدخال البريد الإلكترونى للعميل']);
        }
        $noticeMail = new InvoiceMail([
            'mailable_id'   => $notice->id,
            'mailable_type' => 'Notice',
            'created_by'    => Auth::id(),
            'recipient'     => $notice->customer->email
        ]);
        if($noticeMail->save()){
            Mail::to($notice->customer->email)->bcc(config('custom.userMailBCC'))->queue(new NoticeIssued($notice));
        }

        if(Mail::failures()) {
            return back()->withErrors(['error_msg'=>'فشلت عملية إرسال البريد الإلكترونى للعميل']);
        }
        $noticeMail->is_successful = true;
        $noticeMail->save();
        return back()->with(['success_msg'=>'تم إرسال البريد الإلكترونى للعميل']);
    }

}
