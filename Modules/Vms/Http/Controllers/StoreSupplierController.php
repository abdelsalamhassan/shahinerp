<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreSupplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreSupplierRequest;
use Yajra\DataTables\Facades\DataTables;

class StoreSupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Read') && !Auth::user()->hasPermission('Store Suppliers','Create')){
            abort(403);
        }
        $storeSuppliers    = StoreSupplier::with('user')->latest();
        $pageTitle         = __('vms::vehicle.Resource Supplier');
        $lang              = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($storeSuppliers)
                ->addColumn('tbl_options' , function ($storeSupplier){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_storeSupplier_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreSupplier.delete',['storeSupplier' =>  $storeSupplier->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteStoreSupplier">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('vms::storeSuppliers.index',compact(['pageTitle','storeSuppliers' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreSupplierRequest $request)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Create')){
            abort(403);
        }
        // $request->validate([
        //     'supplier_name_ar'      =>'required|unique:store_suppliers|max:190',
        //     'supplier_name_en'      =>'required|unique:store_suppliers|max:190',
        //     'supplier_address'      =>'nullable|string|max:190',
        //     'supplier_phone'        =>'nullable|string|max:190'
        // ]);
        try{
            $storeSupplier = new StoreSupplier([
                'supplier_name_ar'      =>$request->supplier_name_ar,
                'supplier_name_en'      =>$request->supplier_name_en,
                'supplier_address'      =>$request->supplier_address,
                'supplier_phone'        =>$request->supplier_phone,
                'added_by'              =>Auth::user()->id
            ]);
    
            if($storeSupplier->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
    
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.Adding has been failed'),
                    ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
        
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل تصنيف مواد';
        return response()->json($storeSupplier);
       // return view('vms::storeSuppliers.edit',compact(['pageTitle','storeSupplier']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Update')){
            abort(403);
        }
        // $request->validate([
        //     'supplier_name_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_suppliers')->ignore($storeSupplier->id),
        //     ],
        //     'supplier_name_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_suppliers')->ignore($storeSupplier->id),
        //     ],
        //     'supplier_address'      =>'nullable|string|max:190',
        //     'supplier_phone'        =>'nullable|string|max:190'
        // ]);
        $storeSupplier->supplier_name_ar = $request->supplier_name_ar;
        $storeSupplier->supplier_name_en = $request->supplier_name_en;
        $storeSupplier->supplier_address = $request->supplier_address;
        $storeSupplier->supplier_phone   = $request->supplier_phone;
        $storeSupplier->updated_by       = Auth::id();


        try{
            if($storeSupplier->save()){
                //return redirect(url('/vms/StoreSuppliers'))->with('success_msg','تمت عملية التعديل بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
               // return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   => __('vms::vehicle.Updating has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Updating has been failed'),
            ],500);
        }
       
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Delete')){
            abort(403);
        }
        try{
            if($storeSupplier->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
        
    }
}