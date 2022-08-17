<?php

namespace Modules\Finance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Finance\Entities\Custody;
use Modules\Finance\Entities\CustodyInvoice;

class CustodyController extends Controller
{

    public function index()
    {
        $pageTitle = __('العهد');
        $custodies  = Custody::all();
        return view('finance::custodies.index',compact('pageTitle','custodies'));
    }


    public function create()
    {
        return view('finance::create');
    }

    public function store(Request $request)
    {
       $request->validate([
           'custodian'          => 'required|string',
           'custody_type'       =>'required|string',
           'custody_date'       => 'required|date|before:tomorrow',
           'total_price'        => 'required|numeric|min:0.0001',
           'custody_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
           'custody_notes'     => 'string|nullable',
       ]);

        $custodyNumber = date('Y').date('m').str_pad(1+Custody::withTrashed()->where('created_at','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT);
        $filePath = $request->file('custody_attachment')->store('public/custodies');
        if ($filePath) {
            $custody = new Custody();
            $custody->custody_number     = $custodyNumber;
            $custody->custodian          = $request->custodian;
            $custody->custody_type       = $request->custody_type;
            $custody->custody_date       = $request->custody_date;
            $custody->total_price        = $request->total_price;
            $custody->custody_attachment = $filePath;
            $custody->custody_notes      = $request->custody_notes;
            $custody->added_by           = Auth::id();
            if ($custody->save()) {
                return redirect(url('/finance/custodies/'.$custody->id))->with('success_msg', 'تمت عملية إضافة البيان بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة البيان']);
            }
        }else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }


    }


    public function show(Custody $custody)
    {
        $pageTitle = ' إضافة فواتير للبيان رقم : '.$custody->custody_number;
        $invoices = CustodyInvoice::where('custody_id' , $custody->id)->get();
        $total_invoice_price = $custody->invoices()->sum('total_price');

        return view('finance::custodies.show',compact('pageTitle','custody','invoices','total_invoice_price'));
    }

    public function addCustodyInvoice(Request $request ,Custody $custody)
    {

       $request->validate([
           'invoice_number'      => 'required|string',
           'invoice_description' => 'required|string',
           'invoice_date'        => 'required|date|before:tomorrow',
           'supplier'            => 'required|string',
           'invoice_attachment'  => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
           'invoice_notes'       => 'string|nullable',
       ]);
        $custodyInvoice = new CustodyInvoice();
        $custodyInvoice-> custody_id          = $custody->id;
        $custodyInvoice-> invoice_number      = $request-> invoice_number;
        $custodyInvoice-> invoice_description = $request-> invoice_description;
        $custodyInvoice-> invoice_date        = $request-> invoice_date;
        $custodyInvoice-> supplier            = $request-> supplier;
        $custodyInvoice-> total_price         = $request-> total_price;
        $custodyInvoice-> invoice_notes       = $request-> invoice_notes;
        $custodyInvoice->added_by             = Auth::id();

        $total_invoice_price = $request-> total_price + $custody->invoices()->sum('total_price');
        $invoice_exists = $custody->invoices()->where('invoice_number', '=',  $request-> invoice_number )->get();

        if (count($invoice_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الفاتورة مسبقا للفاتورة'])->withInput($request->input());
        }

        if ( $custody->total_price < $total_invoice_price )
        {
            return back()->withErrors(['error_msg' => 'قيمة الفواتير أعلى من القيمة الفعلية للعهدة']);
        }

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

        if ( $invoice->delete())
        {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');

        }else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف الفاتورة']);
        }
    }

    public function downloadCustodyAttachment(Custody $custody)
    {
        return Storage::download($custody->custody_attachment);
    }

    public function saveCustody(Request $request , Custody $custody)
    {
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
            $custody->is_saved      = true;
            $custody->saved_by      = Auth::user()->id;
            $custody->saved_at      = date('Y-m-d H:i:s');
            $custody->custody_notes = $request->custody_notes;

            if ($custody->save()) {
                return back()->with('success_msg', 'تمت عملية حفظ البيان بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ البيان']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'البيان غير خاصة بك']);
        }
    }

    public function printCustody(Custody $custody)
    {
       dd('Welcome To Print Custody');
    }

    public function edit(Custody $custody)
    {
        $pageTitle = 'تعديل بيان';
        return view('finance::custodies.edit',compact('pageTitle','custody'));
    }


    public function update(Request $request,Custody $custody)
    {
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
