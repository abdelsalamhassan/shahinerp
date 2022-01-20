<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Modules\Einvoice\Entities\Currency;

class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice Currency ', 'Read') && !Auth::user()->hasPermission('Einvoice Currency', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.currencies');

        $currencies = Currency::all();

        return view('einvoice::currencies.index', compact('pageTitle', 'currencies'));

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
        if (!Auth::user()->hasPermission('Einvoice Currency', 'Create')) {
            abort(403);
        }

        $request->validate([
            'is_default' => '',
            'code_en' => 'required',
            'code_ar' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $currencies = new Currency();

        $currencies->code_en = $request->code_en;
        $currencies->code_ar = $request->code_ar;
        $currencies->name_ar = $request->name_ar;
        $currencies->name_en = $request->name_en;
        $currencies->created_by = Auth::id();

        $exist = Currency::where('is_default', '=', 1)->first();

        if ($request->has('is_default')) {
            if ($exist) {
                return back()->withErrors(['error_msg' => 'يوجد عملة افتراضيه بالفعل'])->withInput($request->input());
            } elseif (!$exist) {
                $currencies->is_default = true;
            }

        } else {
            $currencies->is_default = false;
        }

        if ($currencies->save()) {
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
    public function edit(Currency $currency)
    {
        if (!Auth::user()->hasPermission('Einvoice Currency', 'Read')) {
            abort(403);
        }
        $pageTitle = "تعديل بيانات عملة";
        return view('einvoice::currencies.edit', compact('pageTitle', 'currency'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Currency $currency)
    {
        if (!Auth::user()->hasPermission('Einvoice Currency', 'Update')) {
            abort(403);
        }
        $request->validate([
            'is_default' => '',
            'code_en' => 'required',
            'code_ar' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

        $currency->code_en = $request->code_en;
        $currency->code_ar = $request->code_ar;
        $currency->name_ar = $request->name_ar;
        $currency->name_en = $request->name_en;
        $currency->updated_by = Auth::id();
        $exist = Currency::where('is_default', '=', 1)->first();

        if ($request->has('is_default')) {
            if ($exist && $request->is_default =  $currency->is_default) {
                $currency->is_default = true;
            } 
            elseif ($exist && $request->is_default = 1) {
                return back()->withErrors(['error_msg' => 'يوجد عملة افتراضيه بالفعل'])->withInput($request->input());
            } 
            elseif ($exist && $request->is_default = null) {
                $currency->is_default = 0;
            } 
            elseif (!$exist && $request->is_default = 1) {
                $currency->is_default = 1;
            } 
        } 
        else {
            $currency->is_default = 0;
        }

        if ($currency->save()) {
            return redirect(url('/einvoice/currencies'))->with('success_msg', 'تمت عملية التعديل بنجاح');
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
