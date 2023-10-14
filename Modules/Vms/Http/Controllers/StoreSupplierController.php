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
        $storeSuppliers    = StoreSupplier::with('user')->select('store_suppliers.*');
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
        try{
            $storeSupplier = new StoreSupplier([
                'supplier_name_ar'      =>$request->supplier_name_ar,
                'supplier_name_en'      =>$request->supplier_name_en,
                'supplier_address'      =>$request->supplier_address,
                'supplier_phone'        =>$request->supplier_phone,
                'added_by'              =>Auth::user()->id
            ]);

            if($storeSupplier->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),

                ],200);
            }else{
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
        return response()->json($storeSupplier);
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
        $storeSupplier->supplier_name_ar = $request->supplier_name_ar;
        $storeSupplier->supplier_name_en = $request->supplier_name_en;
        $storeSupplier->supplier_address = $request->supplier_address;
        $storeSupplier->supplier_phone   = $request->supplier_phone;
        $storeSupplier->updated_by       = Auth::id();


        try{
            if($storeSupplier->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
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
        $invoices_count = $storeSupplier->invoices()->count();
        if($invoices_count){
            return response()->json([
                'success'   => false,
                'status'    => 400,
                'message'   =>  __('Cannot Delete Supplier with existing invoices'),
                'count'   =>  $invoices_count,
            ],400);
        }
        try{
            if($storeSupplier->delete()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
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
