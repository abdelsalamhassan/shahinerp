<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\PaymentTerm;
use Modules\Einvoice\Entities\PaymentType;

class PaymentTermController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        
        if (!Auth::user()->hasPermission('Einvoice PaymentTerm', 'Read') && !Auth::user()->hasPermission('Einvoice PaymentTerm', 'Create')) {
            abort(403);
        }
        $pageTitle = __('einvoice::einvoice.payment_terms');
        $payment_terms = PaymentTerm::with('creator')->get();
        $payment_types = PaymentType::all();
        return view('einvoice::payment_terms.index',compact('payment_terms', 'payment_types','pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('einvoice::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Einvoice PaymentTerm', 'Create')) {
            abort(403);
        }
        $request->validate([
            'payment_type_id' => 'required|integer|exists:payment_types,id',
            'name_ar' => 'required',
            'name_en' => 'required',
            'days' => 'required'
        ]);
        
        $payment_term = new PaymentTerm();
        $payment_term-> payment_type_id = $request->payment_type_id ;
        $payment_term-> name_ar  = $request-> name_ar;
        $payment_term-> name_en = $request-> name_en;
        $payment_term-> days = $request-> days;
        $payment_term-> created_by = Auth::id();
   
    if ($payment_term ->save())
    {
        return back()->with('success_msg','تم إضافة شرط الدفع بنجاح');
    }else
    {
        return back()->withErrors(['error_msg'=>'فشلت عملية إضافة شرط الدفع']);
    }
}
    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('einvoice::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(PaymentTerm $term)
    {
        if (!Auth::user()->hasPermission('Einvoice PaymentTerm', 'Read')) {
            abort(403);
        }
        $pageTitle = '';
        $payment_types = PaymentType::all();
        return view('einvoice::payment_terms.edit',compact('payment_types','term','pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, PaymentTerm $term)
    {
        if (!Auth::user()->hasPermission('Einvoice PaymentTerm', 'Update')) {
            abort(403);
        }
        $request->validate([
            'payment_type_id' => 'required|integer|exists:payment_types,id',
            'name_ar' => 'required',
            'name_en' => 'required',
            'days' => 'required'
        ]);
        
        $term-> payment_type_id = $request->payment_type_id ;
        $term-> name_ar  = $request-> name_ar;
        $term-> name_en = $request-> name_en;
        $term-> days = $request-> days;
        $term-> updated_by = Auth::id();
   
    if ($term ->save())
    {
        return redirect(url('einvoice/paymentTerms'))->with('success_msg','تم تعديل شرط الدفع بنجاح');
    }else
    {
        return back()->withErrors(['error_msg'=>'فشلت عملية تعديل شرط الدفع']);
    }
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
