<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceSupplier;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Maintenance Suppliers','Read') && !Auth::user()->hasPermission('Maintenance Suppliers','Create')){
            abort(403);
        }
        $pageTitle = 'الموردين';
        $suppliers = MaintenanceSupplier::all();
        return view('maintenance::suppliers.index',compact('pageTitle','suppliers'));

    }//End Of Index Function


    /*public function create()
    {
        return view('maintenance::create');
    }*/


    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Maintenance Suppliers','Create')){
            abort(403);
        }
        $request->validate([
           'supplier_name_ar' => 'required|unique:maintenance_suppliers|string|min:2',
           'supplier_name_en' => 'required|unique:maintenance_suppliers|string|min:2',
           'supplier_phone'=>'nullable|unique:maintenance_suppliers|numeric',
           'supplier_address' => 'required|string|min:2',
           'supplier_website' => [ 'unique:maintenance_suppliers','nullable', 'url', 'regex:/((http:|https:)\/\/)[^\/]+/']
        ]);


        if (MaintenanceSupplier::create($request->all())->save())
        {
            return back()->with('success_msg','تمت عملية الاضافه بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الاضافه')->withInput($request->input());
        }


    }//End Of Store Function


    /*public function show($id)
    {
        return view('maintenance::show');
    }*/


    public function edit(MaintenanceSupplier $supplier)
    {

        if(!Auth::user()->hasPermission('Maintenance Suppliers','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل المورد';
        return view('maintenance::suppliers.edit',compact(['pageTitle','supplier']));

    }//End Of Edit Function


    public function update(Request $request , MaintenanceSupplier $supplier)
    {

        if(!Auth::user()->hasPermission('Maintenance Suppliers','Update')){
            abort(403);
        }

       $request->validate([
           'supplier_name_ar' => [
               'required',
           Rule::unique('maintenance_suppliers')->ignore($supplier->id),
           ],

           'supplier_name_en' => [
               'required',
          Rule::unique('maintenance_suppliers')->ignore($supplier->id),
           ],
           'supplier_address'=> 'required',
           'supplier_phone'=>
               [
                   'nullable',
                   'numeric',
                   Rule::unique('maintenance_suppliers')->ignore($supplier->id),

               ],

          'supplier_website'=>
              [
                  'nullable',
                  'url',
                  'regex:/((http:|https:)\/\/)[^\/]+/',
                  Rule::unique('maintenance_suppliers')->ignore($supplier->id),
              ]
        ]);


        $supplier->update($request->all());

        if ($supplier->save())
        {
            return redirect(url('/maintenance/suppliers'))->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل');
        }

    }//End Of Update Function


    public function destroy(MaintenanceSupplier $supplier)
    {
        if(!Auth::user()->hasPermission('Maintenance Suppliers','Delete')){
            abort(403);
        }

        if(count($supplier->invoices)>0){
            return back()->withErrors('error_msg','This Supplier Have Invoices Cannot Be Deleted , هذا المورد لديه فواتير في النظام لا يمكن حذفه');
        }
        if ($supplier->delete())
        {
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الحذف');
        }
    }//End Of destroy function


}
