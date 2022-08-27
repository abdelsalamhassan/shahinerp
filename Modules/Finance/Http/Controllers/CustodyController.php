<?php

namespace Modules\Finance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\Finance\Entities\Custodian;
use Modules\Finance\Entities\Custody;
use Modules\Finance\Entities\CustodyInvoice;
use Modules\Finance\Entities\CustodyType;
use NumberToWords\NumberToWords;
use Yajra\DataTables\Facades\DataTables;

class CustodyController extends Controller
{

    public function index()
    {
        if (!Auth::user()->hasPermission('Custody Custodies ', 'Read') && !Auth::user()->hasPermission('Custody Custodies', 'Create')) {
            abort(403);
        }
        $pageTitle = __('العهد');
        $custodies  = Custody::with('invoices','custodyType','custodian','user');
        $custodians = Custodian::all();
        $custodyTpes = CustodyType::all();
        if(request()->ajax()){
            return DataTables::of($custodies)
                ->addColumn('total_invoice_price', function ($custody){
                    return $custody->invoices->sum('total_price');
                })
                ->addColumn('diffPrice', function ($custody){
                    return $custody->total_price - $custody->invoices->sum('total_price');
                })
                ->addColumn('status', function ($custody){
                    if ($custody->is_saved && !$custody->is_accounting_approved)
                    {
                        return ' بإنتظار موافقة المالية' ;
                    }
                    else if ($custody->is_saved && $custody->is_accounting_approved)
                    {
                        return 'مغلق';
                    }else
                    {
                        return 'تحت الإنشاء';
                    }
                })
                ->addColumn('tbl_options' , function ($custody){
                    return '
                            <a href=" '.route('custodies.show',$custody->id).' " target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm"> <i class="fa fa-folder-open"></i> </button>
                            </a>

                            '.($custody->custody_attachment?'
                            <a href="'.route('custodies.download',$custody->id).'" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Custody Attachment">  <i class="fa fa-download" ></i>  </button>
                            </a>
                            ':'').'

                            '.($custody->pr_attachment?'
                            <a href="'.route('custodies.downloadPR',$custody->id).'" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download PR">  <i class="fa fa-download" ></i>  </button>
                            </a>
                            ':'').'

                            '.(($custody->is_accounting_approved)?'
                            <a href="'.route('custodies.print',$custody->id).'" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm"> <i class="fa fa-print"></i>  </button>
                            </a>
                            ':'').'

                            '.((!$custody->is_saved)?'
                            <a href="'.route('custodies.edit',$custody->id).'">
                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i> </button>
                            </a>
                            <form class="inline-block frm_del_vClassification" method="post"
                                  action="'.route('custodies.destroy',$custody->id).'">'
                                .csrf_field()
                                .method_field('Delete').'
                                <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit"> <i class="fa fa-trash"></i>
                                </button>
                            </form>':''
                        );
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('finance::custodies.index',compact('pageTitle','custodies','custodians','custodyTpes'));
    }

    public function create()
    {
        return view('finance::create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Create')) {
            abort(403);
        }
       $request->validate([
           'additional_custody_number'  => 'string|nullable',
           'custodian_id'               => 'required|integer|exists:custodians,id',
           'custody_type_id'             =>'required|integer|exists:custody_types,id',
           'custody_date'               => 'required|date|before:tomorrow',
           'total_price'                => 'required|numeric|min:0.0001',
           'custody_attachment'         => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
           'pr_attachment'              => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
           'custody_notes'              => 'string|nullable',
       ]);

        $custodyNumber = date('Y').date('m').str_pad(1+Custody::withTrashed()->where('created_at','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT);

            $custody = new Custody();
            $custody->custody_number            = $custodyNumber;
            $custody->additional_custody_number = $request->additional_custody_number;
            $custody->custodian_id              = $request->custodian_id;
            $custody->custody_type_id           = $request->custody_type_id;
            $custody->custody_date              = $request->custody_date;
            $custody->total_price               = $request->total_price;
            $custody->custody_notes             = $request->custody_notes;
            $custody->added_by                  = Auth::id();

            if ($request->hasFile('custody_attachment') && $request->hasFile('pr_attachment')){
                $filePath1 = $request->file('custody_attachment')->store('public/custodies/custodyInvoices');
                $filePath2 = $request->file('pr_attachment')->store('public/custodies/purchaseOrder');
                $custody->custody_attachment =  $filePath1;
                $custody->pr_attachment =  $filePath2;
            }
            if ($custody->save()) {
                return redirect(url('/finance/custodies/'.$custody->id))->with('success_msg', 'تمت عملية إضافة البيان بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة البيان']);
            }



    }

    public function show(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies ', 'Read')) {
            abort(403);
        }
        $pageTitle = ' إضافة فواتير للبيان رقم : '.$custody->custody_number;
        $invoices = CustodyInvoice::where('custody_id' , $custody->id)->get();

        $total_invoice_price = $custody->invoices()->sum('total_price');

        $numberToWords          = new NumberToWords();
        $currencyTransformer    = $numberToWords->getCurrencyTransformer('ar');
        $price_in_wrods        = $total_invoice_price>0?'فقط '.$currencyTransformer->toWords($total_invoice_price*100 ,'SAR').' لا غير':'';

        return view('finance::custodies.show',compact('pageTitle','custody','invoices','total_invoice_price','price_in_wrods'));
    }

    public function addCustodyInvoice(Request $request ,Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Create')) {
            abort(403);
        }
       $request->validate([
           'invoice_number'      => 'required|string',
//           'invoice_description' => 'required|string',
           'invoice_date'        => 'required|date|before:tomorrow',
           'supplier'            => 'required|string',
           'invoice_attachment'  => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
           'invoice_notes'       => 'string|nullable',
       ]);
        $custodyInvoice = new CustodyInvoice();
        $custodyInvoice-> custody_id              = $custody->id;
        $custodyInvoice-> invoice_number          = $request-> invoice_number;
        $custodyInvoice-> purchase_request_number = $request-> purchase_request_number;
        $custodyInvoice-> department              = $request-> department;
        $custodyInvoice-> invoice_date            = $request-> invoice_date;
        $custodyInvoice-> supplier                = $request-> supplier;
        $custodyInvoice-> total_price             = $request-> total_price;
        $custodyInvoice-> invoice_notes           = $request-> invoice_notes;
        $custodyInvoice->added_by                 = Auth::id();

        $total_invoice_price = $request-> total_price + $custody->invoices()->sum('total_price');
        $invoice_exists = $custody->invoices()->where('invoice_number', '=',  $request-> invoice_number )->get();

        if (count($invoice_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الفاتورة مسبقا للفاتورة'])->withInput($request->input());
        }

//        if ( $custody->total_price < $total_invoice_price )
//        {
//            return back()->withErrors(['error_msg' => 'قيمة الفواتير أعلى من القيمة الفعلية للعهدة']);
//        }

        if ($request->hasFile('invoice_attachment')){
            $filePath = $request->file('invoice_attachment')->store('public/custodyInvoices');
            $custodyInvoice->invoice_attachment =  $filePath;
        }
        if ($custodyInvoice->save()) {
            return back()->with(['success_msg', 'تمت عملية إضافة الفاتورة بنجاح']);
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الفاتورة']);
        }
    }

    public function deleteInvoice(CustodyInvoice $invoice)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Delete') && !$invoice->custody->is_saved) {
            abort(403);
        }
        if ( $invoice->delete())
        {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');

        }else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف الفاتورة']);
        }
    }

    public function downloadCustodyAttachment(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Read')) {
            abort(403);
        }
        if ($custody->custody_attachment) {
            return Storage::download($custody->custody_attachment);
        } else {
            return back()->withErrors(['error_msg' => ' لم يتم رفع أى ملفات لهذا البيان . ']);
        }

    }
    public function downloadPRAttachment(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Read')) {
            abort(403);
        }
        if ($custody->pr_attachment) {
            return Storage::download($custody->pr_attachment);
        } else {
            return back()->withErrors(['error_msg' => ' لم يتم رفع أى ملفات لهذا البيان . ']);
        }

    }

    public function saveCustody(Request $request , Custody $custody)
    {

        if (!Auth::user()->hasPermission('Custody Custodies', 'Create')) {
            abort(403);
        }
        $request->validate([
            'invoice_notes' => 'string|nullable',
        ]);

        if (count($custody->invoices()->get()) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى فواتير للبيان']);
        }
        if (Auth::user()->id == $custody->user->id) {
            if ($custody->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ البيان مسبقا']);
            }
            $custody->is_saved       = true;
            $custody->saved_by       = Auth::user()->id;
            $custody->saved_at       = date('Y-m-d H:i:s');
            $custody->price_in_words = $request->price_in_words;
            $custody->custody_notes  = $request->custody_notes;

            if ($custody->save()) {
                return back()->with('success_msg', 'تمت عملية حفظ البيان بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ البيان']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'البيان غير خاص بك']);
        }
    }

    public function accountApproval( Request $request , Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Create')) {
            abort(403);
        }
        if (!($custody->is_saved && ( ((!$custody->is_accounting_approved) && Auth::user()->hasPermission('Custody Custodies Account Approval', 'Update') )))) {
            abort(403);
        }

        $request->validate([
            'is_accounting_approved' => 'required|boolean',
        ]);
        try {
            DB::beginTransaction();
            if ((!$custody->is_accounting_approved) ) {
                $custody->is_accounting_approved = $request->is_accounting_approved;
                $custody->accounting_approved_at = date('Y-m-d H:i:s');
                $custody->accounting_approved_by = Auth::user()->id;
                $custody->save();

                if ($request->is_accounting_approved)
                {
                    $custody->is_accounting_approved = $request->is_accounting_approved;
                    $custody->save();
                }
                else{
                    $custody->is_saved = false;
                }
                $custody->save();
            }
            DB::commit();
            return back()->with('success_msg', 'تم تعديل حالة الموافقة على  البيان');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة على البيان '])->withInput($request->input());
        }
    }

    public function printCustody(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Read')) {
            abort(403);
        }
      //        $custodies  = Custody::with('invoices','custodyType','custodian')->where('id' , $custody->id)->get();
        $invoices = CustodyInvoice::where('custody_id' , $custody->id)->with('custody')->get();
        $totalprice = $invoices->sum('total_price');

        return  view('finance::custodies.report',compact('invoices','custody','totalprice'));
    }

    public function edit(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Update')) {
            abort(403);
        }
        $pageTitle = 'تعديل بيان';
        return view('finance::custodies.edit',compact('pageTitle','custody'));
    }

    public function update(Request $request,Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Update')) {
            abort(403);
        }
        $request->validate([
            'custodian'          => 'required|string',
            'custody_type'       =>'required|string',
            'custody_date'       => 'required|date|before:tomorrow',
            'total_price'        => 'required|numeric|min:0.0001',
            'custody_attachment' => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
            'custody_notes'      => 'string|nullable',
        ]);

         if ( $custody->is_saved)
         {
             return redirect()->route('custodies.index')->withErrors(['error_msg' => 'لا يمكن تعديل بيان تم حفظه']);
         }
        if ($request->hasFile('invoice_attachment')) {
            $filePath = $request->file('custody_attachment')->store('public/custodies');
            if ($filePath) {
                $custody->custody_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
        $custody-> custodian    = $request->custodian;
        $custody->custody_type  = $request-> custody_type;
        $custody->custody_date  = $request->custody_date;
        $custody->total_price   = $request->total_price;
        $custody->custody_notes = $request->custody_notes;

        if ($custody->save()) {
            return redirect(url('/finance/custodies'))->with('success_msg', 'تمت عملية تعديل البيان بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة البيان']);
        }

    }

    public function destroy(Custody $custody)
    {
        if (!Auth::user()->hasPermission('Custody Custodies', 'Delete')) {
            abort(403);
        }
       if ($custody->is_save)
       {
           return back()->withErrors(['error_msg' => 'لا يمكن حذف بيان تم حفظه']);
       }
        if (!$custody->is_save) {
            try {
                DB::beginTransaction();
                foreach ($custody->invoices as $invoice) {
                    $invoice->delete();
                }
                $custody->delete();
                DB::commit();
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error_msg' => 'فشلت عملية  الحذف']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف بيان تم حفظه']);
        }

    }
}
