<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Maintenance\Entities\MaintenanceSupplier;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'الموردين';
        $suppliers = MaintenanceSupplier::all();
        return view('maintenance::suppliers.index',compact('pageTitle','suppliers'));

    }//End Of Index Function


    public function create()
    {
        return view('maintenance::create');
    }


    public function store(Request $request)
    {


        $request->validate([
           'supplier_name_ar' => 'required',
           'supplier_name_en' => 'required',
           'supplier_address' => 'required',
           'supplier_website' => 'required',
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


    public function show($id)
    {
        return view('maintenance::show');
    }


    public function edit(MaintenanceSupplier $supplier )
    {

        $pageTitle = 'تعديل المورد';
        return view('maintenance::suppliers.edit',compact(['pageTitle','supplier']));

    }//End Of Edit Function


    public function update(Request $request , MaintenanceSupplier $supplier)
    {

       $request->validate([
           'supplier_name_ar' => 'required|unique:maintenance_suppliers,supplier_name_ar'.$supplier->id,
           'supplier_name_en' => 'required|unique:maintenance_supplier_name_en'.$supplier->id,
           'supplier_address'=> 'required',
           'supplier_website'=> 'required',
        ]);


        $supplier->update($request->all());

        if ($supplier->save())
        {
            return redirect('maintenance/suppliers')->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل');
        }

    }//End Of Update Function


    public function destroy(MaintenanceSupplier $supplier)
    {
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
