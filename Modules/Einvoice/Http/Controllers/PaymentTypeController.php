<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\PaymentType;

class PaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice PaymentType', 'Read') && !Auth::user()->hasPermission('Einvoice PaymentType', 'Create')) {
            abort(403);
        }
        $pageTitle = __('einvoice::einvoice.paymentType');
        $paymentTypes = PaymentType::with('creator')->get();
        return view('einvoice::payment_types.index', compact('pageTitle', 'paymentTypes'));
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
        if ( !Auth::user()->hasPermission('Einvoice PaymentType', 'Create')) {
            abort(403);
        }
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $paymentType = new PaymentType();
        $paymentType->name_ar = $request->name_ar;
        $paymentType->name_en = $request->name_en;
        $paymentType->created_by = Auth::id();

        if ($paymentType->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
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
    public function edit(PaymentType $paymentType)
    {
        if ( !Auth::user()->hasPermission('Einvoice PaymentType', 'Read')) {
            abort(403);
        }
        $pageTitle = __('einvoice::einvoice.paymentType');
        return view('einvoice::payment_types.edit', compact('pageTitle', 'paymentType'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, PaymentType $paymentType)
    {
        if ( !Auth::user()->hasPermission('Einvoice PaymentType', 'Update')) {
            abort(403);
        }
        $request->validate([
            'name_ar' => 'required|unique:payment_types,name_ar,'.$paymentType->id,
            'name_en' => 'required|unique:payment_types,name_en,'.$paymentType->id,
        ]);

        $paymentType->name_ar = $request->name_ar;
        $paymentType->name_en = $request->name_en;
        $paymentType->updated_by = Auth::id();

        if ($paymentType->save()) {
            return redirect(url('einvoice/paymentTypes'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل')->withInput($request->input());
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
