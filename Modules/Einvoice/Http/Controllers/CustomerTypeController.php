<?php

namespace Modules\Einvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Einvoice\Entities\Company;
use Modules\Einvoice\Entities\Customer;
use Illuminate\Database\Eloquent\Builder;
use Modules\Einvoice\Entities\CustomerType;

class CustomerTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Einvoice CustomerType ', 'Read') && !Auth::user()->hasPermission('Einvoice CustomerType', 'Create')) {
            abort(403);
        }

        $pageTitle = __('einvoice::einvoice.customersType');

        $companies = auth()->user()->invoicedCompanies;

         $customers = CustomerType::whereHas('company', function(Builder $query){
             $query->whereHas('invoicers',function(Builder $filter){
                 $filter->where('invoicer_id',Auth::id());
             });
             $query->orWhereHas('supervisors',function(Builder $filter){
                 $filter->where('supervisor_id',Auth::id());
             });
         })->with('company')->get();

        if (Auth::user()->groups()->where('group_name','System Administrator')->count()) {
            $customers = CustomerType::with('company')->get();
            $companies = Company::all();
        }
        return view('einvoice::customersType.index', compact('companies', 'pageTitle','customers'));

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
        if (!Auth::user()->hasPermission('Einvoice CustomerType ', 'Create')) {
    abort(403);
}

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'code' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);

         $customers = new CustomerType();
         $customers-> company_id   = $request-> company_id;
         $customers->  code  = $request-> code;
         $customers->  name_ar  = $request->name_ar ;
         $customers->  name_en  = $request->name_en ;
         $customers->created_by = Auth::id();



        if ($customers->save()) {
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
    public function edit(CustomerType $type)
    {
        if (!Auth::user()->hasPermission('Einvoice CustomerType ', 'Read')) {
            abort(403);
        }
        $pageTitle = "تعديل بيانات انواع العملاء";
        $companies = Company::all();
        return view('einvoice::customersType.edit',compact('pageTitle','type','companies'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, CustomerType $type)
    {
        if (!Auth::user()->hasPermission('Einvoice CustomerType ', 'Update')) {
            abort(403);
        }
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'code'       => "required|unique:customer_types,code,{$type->id},id,company_id,{$request['company_id']}",
            'name_ar'    => "required|string|max:190|unique:customer_types,name_ar,{$type->id},id,company_id,{$request['company_id']}",
            'name_en'    => "required|string|max:190|unique:customer_types,name_en,{$type->id},id,company_id,{$request['company_id']}",
        ]);
         $type->company_id = $request-> company_id;
         $type->code       = $request-> code;
         $type->name_ar    = $request->name_ar ;
         $type->name_en    = $request->name_en ;
         $type->updated_by = Auth::id();



        if ($type->save()) {
            return redirect(url('einvoice/customersType'))->with('success_msg', 'تمت عملية التعديل بنجاح');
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

